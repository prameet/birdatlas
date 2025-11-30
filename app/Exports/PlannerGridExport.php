<?php

namespace App\Exports;

use App\Models\Walk;
use App\Models\Subcell;
use Carbon\Carbon;

class PlannerGridExport
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    /**
     * Build and return the data for Excel export
     */
    public function getData()
    {
        $tz = config('app.timezone') ?? 'UTC';
        $start = Carbon::parse($this->filters['start_date'] ?? now()->format('Y-m-d'), $tz)->startOfDay();
        $end = Carbon::parse($this->filters['end_date'] ?? $start->copy()->addDays(10)->format('Y-m-d'), $tz)->endOfDay();

        // Build date columns
        $dates = [];
        $cursor = $start->copy();
        while ($cursor->lte($end)) {
            $dates[] = $cursor->format('Y-m-d');
            $cursor->addDay();
        }

        // Subcells list
        $subcellQuery = Subcell::query();
        if (!empty($this->filters['cluster'])) $subcellQuery->where('cluster', $this->filters['cluster']);
        if (!empty($this->filters['subcell'])) $subcellQuery->where('id', $this->filters['subcell']);
        $subcells = $subcellQuery->orderBy('cellname')->get();

        // Fetch relevant walks once and group
        $walkQuery = Walk::whereBetween('slot', [$start->toDateTimeString(), $end->toDateTimeString()]);
        if (!empty($this->filters['cluster'])) {
            $walkQuery->whereHas('subcell', function($q) {
                $q->where('cluster', $this->filters['cluster']);
            });
        }
        if (!empty($this->filters['subcell'])) {
            $walkQuery->where('subcell_id', $this->filters['subcell']);
        }
        if (!empty($this->filters['lead'])) {
            $walkQuery->where('lead', $this->filters['lead']);
        }
        if (!empty($this->filters['status'])) {
            $walkQuery->where('status', $this->filters['status']);
        }

        $walks = $walkQuery->get()->groupBy('subcell_id')->map(function($g) {
            return $g->groupBy(function($w) {
                return Carbon::parse($w->slot)->format('Y-m-d');
            });
        });

        // Handle "Hide Blanks" - filter out subcells with no walks in selected date range and filters
        if (!isset($this->filters['hide_blanks']) || $this->filters['hide_blanks']) {
            $walksCollection = $walkQuery->get(); // Get the actual walks collection for filtering
            $subcells = $subcells->filter(function($subcell) use ($walksCollection) {
                return $walksCollection->where('subcell_id', $subcell->id)->isNotEmpty();
            });
        }

        // Build headings dynamically: Subcell ID, Subcell NiceName, Completed, Coming Up, dates...
        $headings = ['Subcell ID', 'Subcell NiceName', 'Completed', 'Coming Up'];
        foreach ($dates as $d) {
            $headings[] = Carbon::parse($d)->format('d M Y'); // e.g. 15 Nov 2025
        }

        // Build rows: one row per subcell with Completed, ComingUp and each date's leads (line separated)
        $rows = [];
        foreach ($subcells as $subcell) {
            // Completed & Coming Up (same logic as view)
            $completed = (int)$subcell->startupcompleted + (int)$subcell->walks()->whereIn('status',['COMPLETED','FORWARDED'])->count();
            $comingUp = (int)$subcell->walks()->where('status','PENDING')->whereBetween('slot', [$start->toDateTimeString(), $end->toDateTimeString()])->count();

            $row = [
                $subcell->id,
                $subcell->cellname,
                $completed,
                $comingUp,
            ];

            foreach ($dates as $d) {
                $cellText = '';
                if (isset($walks[$subcell->id]) && isset($walks[$subcell->id][$d])) {
                    $leads = $walks[$subcell->id][$d]->pluck('lead')->filter()->unique()->values();
                    // join by newline for excel cell
                    $cellText = $leads->implode("\n");
                }
                $row[] = $cellText;
            }

            $rows[] = $row;
        }

        return [
            'headings' => $headings,
            'data' => $rows,
        ];
    }
}
