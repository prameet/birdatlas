<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Walk;
use App\Models\Subcell;
use Carbon\Carbon;
use App\Exports\PlannerGridExport;
use Maatwebsite\Excel\Excel;

class OutputController extends Controller
{
    /**
     * Show planner index: filtered walks list
     */
    public function index(Request $request)
    {
        $tz = config('app.timezone') ?? 'UTC';

        // Default start date
        $start = Carbon::now($tz)->format('Y-m-d');

        // Filters
        $cluster = $request->input('cluster');
        $subcellId = $request->input('subcell');
        $status = $request->input('status');
        $startDate = $request->input('start_date') ?: $start;

        // Query walks with filters
        $walksQuery = Walk::with('subcell')
            ->when($cluster, function ($q) use ($cluster) {
                $q->whereHas('subcell', fn($sq) => $sq->where('cluster', $cluster));
            })
            ->when($subcellId, function ($q) use ($subcellId) {
                $q->where('subcell_id', $subcellId);
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->when($startDate, function ($q) use ($startDate, $tz) {
                $q->whereDate('slot', '>=', Carbon::parse($startDate, $tz)->startOfDay());
            })
            ->orderBy('slot', 'desc');

        $walks = $walksQuery->paginate(20);

        // Filter lists
        $clusters = Subcell::select('cluster')->distinct()->pluck('cluster');
        $subcells = Subcell::sortBySubcell()->get();

        return view('planner.index', compact('clusters', 'subcells', 'walks', 'start'));
    }

    /**
     * Show planner grid: today -> today + 10 days
     */
    public function grid(Request $request)
    {
        $tz = config('app.timezone') ?? 'UTC'; // app timezone (should be Asia/Kolkata in your env)

        // Get max slot date from walks
        $maxSlot = Walk::max('slot');
        $maxSlotDate = $maxSlot ? Carbon::parse($maxSlot, $tz)->toDateString() : Carbon::now($tz)->toDateString();

        // Default date range according to requirements
        $today = Carbon::now($tz)->toDateString();
        $defaultEndDate = Carbon::parse($maxSlotDate, $tz)->toDateString();
        $maxAllowedEndDate = Carbon::now($tz)->addDays(60)->toDateString();

        // End date validation: less than now()+60 days
        if (Carbon::parse($defaultEndDate, $tz)->gt(Carbon::parse($maxAllowedEndDate, $tz))) {
            $defaultEndDate = $maxAllowedEndDate;
        }

        $start = Carbon::now($tz)->startOfDay();
        $end = Carbon::parse($defaultEndDate, $tz)->endOfDay();

        // Override with user-supplied start/end if provided
        if ($request->filled('start_date')) {
            $sd = Carbon::parse($request->input('start_date'), $tz)->startOfDay();
            $start = $sd;
        }
        if ($request->filled('end_date')) {
            $ed = Carbon::parse($request->input('end_date'), $tz)->endOfDay();
            // Validate end date <= max(slot)+60 days and >= start date
            if ($ed->lte(Carbon::parse($maxAllowedEndDate, $tz)) && $ed->gte($start)) {
                $end = $ed;
            }
        }

        // Validate start date: less than max(slot) and less than end date
        if ($start->gte(Carbon::parse($maxSlotDate, $tz)) || $start->gte($end)) {
            $start = Carbon::now($tz)->startOfDay();
        }

        // Build list of dates for columns (Y-m-d and display label)
        $dates = [];
        $cursor = $start->copy();
        while ($cursor->lte($end)) {
            $dates[] = [
                'date' => $cursor->format('Y-m-d'),
                'label' => $cursor->format('d M Y'), // e.g. 15 Nov 2025
            ];
            $cursor->addDay();
        }

        // Filters from request
        $cluster = $request->input('cluster');
        $subcellId = $request->input('subcell');
        $leadFilter = $request->input('lead');
        $status = $request->input('status');

        // Query walks in date range and apply filters
        $walkQuery = Walk::with('subcell')
            ->whereBetween('slot', [$start->toDateTimeString(), $end->toDateTimeString()]);

        if ($cluster) {
            $walkQuery->whereHas('subcell', fn($q) => $q->where('cluster', $cluster));
        }
        if ($subcellId) {
            $walkQuery->where('subcell_id', $subcellId);
        }
        if ($leadFilter) {
            $walkQuery->where('lead', $leadFilter);
        }
        if ($status) {
            $walkQuery->where('status', $status);
        }

        // eager load subcells and get walks
        $walks = $walkQuery->orderBy('slot')->get();

        // Group walks by subcell_id -> date (Y-m-d) for quick lookup in blade
        $grouped = $walks->groupBy('subcell_id')->map(function ($group) {
            return $group->groupBy(function ($w) {
                return \Carbon\Carbon::parse($w->slot)->format('Y-m-d');
            });
        });

        // Load subcells (respecting cluster/subcell filter) - display all subcells
        $subcellsQuery = Subcell::query();
        if ($cluster) $subcellsQuery->where('cluster', $cluster);
        if ($subcellId) $subcellsQuery->where('id', $subcellId);
        $subcells = $subcellsQuery->sortBySubcell()->get();

        // Prepare totals
        $totals = [
            'completed' => 0,
            'coming_up' => 0,
            'by_date' => array_fill(0, count($dates), 0),
        ];

        // Calculate totals based on actual data
        foreach ($subcells as $scIndex => $subcell) {
            // Completed defined as startupcompleted + count(COMPLETED, FORWARDED)
            $completed = (int)$subcell->startupcompleted + (int)$subcell->walks()->whereIn('status', ['COMPLETED', 'FORWARDED'])->count();
            $comingUp = (int)$subcell->walks()->where('status', 'PENDING')->whereBetween('slot', [$start->toDateTimeString(), $end->toDateTimeString()])->count();

            $totals['completed'] += $completed;
            $totals['coming_up'] += $comingUp;
        }

        // For per-date totals use grouped walks
        foreach ($dates as $i => $d) {
            $dateKey = $d['date'];
            // count across all subcells
            $count = $walks->filter(function ($w) use ($dateKey) {
                return Carbon::parse($w->slot)->format('Y-m-d') === $dateKey;
            })->count();
            $totals['by_date'][$i] = $count;
        }

        // Filter lists for filters dropdown
        $clusters = Subcell::select('cluster')->distinct()->pluck('cluster');
        $allSubcells = Subcell::sortBySubcell()->get();
        $leads = Walk::select('lead')->distinct()->pluck('lead');

        return view('planner.grid', [
            'dates' => $dates,
            'subcells' => $subcells,
            'groupedWalks' => $grouped, // groupedWalks[subcell_id][Y-m-d] => collection of walks
            'totals' => $totals,
            'clusters' => $clusters,
            'allSubcells' => $allSubcells,
            'leads' => $leads,
            'filters' => [
                'cluster' => $cluster,
                'subcell' => $subcellId,
                'lead' => $leadFilter,
                'status' => $status,
                'start_date' => $start->format('Y-m-d'),
                'end_date' => $end->format('Y-m-d'),
            ],
        ]);
    }

    /**
     * Export the same grid as an Excel file
     */
    public function exportGrid(Request $request)
    {
        // Build same filters and date range so export matches view
        $tz = config('app.timezone') ?? 'UTC';

        // Get max slot date from walks (same logic as grid method)
        $maxSlot = Walk::max('slot');
        $maxSlotDate = $maxSlot ? Carbon::parse($maxSlot, $tz)->toDateString() : Carbon::now($tz)->toDateString();

        $defaultEndDate = Carbon::parse($maxSlotDate, $tz)->toDateString();
        $maxAllowedEndDate = Carbon::now($tz)->addDays(60)->toDateString();

        if (Carbon::parse($defaultEndDate, $tz)->gt(Carbon::parse($maxAllowedEndDate, $tz))) {
            $defaultEndDate = $maxAllowedEndDate;
        }

        $start = $request->filled('start_date') ? Carbon::parse($request->input('start_date'), $tz)->startOfDay() : Carbon::now($tz)->startOfDay();
        $end = $request->filled('end_date') ? Carbon::parse($request->input('end_date'), $tz)->endOfDay() : Carbon::parse($defaultEndDate, $tz)->endOfDay();

        $filters = $request->only(['cluster', 'subcell', 'lead', 'status', 'hide_blanks']);
        $filters['start_date'] = $start->format('Y-m-d');
        $filters['end_date'] = $end->format('Y-m-d');

        // Create export instance and get data
        $export = new \App\Exports\PlannerGridExport($filters);
        $exportData = $export->getData();

        // Create CSV content manually since Excel package is having issues
        $filename = 'planner_grid_' . date('Y-m-d_H-i-s') . '.csv';

        // Create CSV content
        $csvData = [];
        $csvData[] = $exportData['headings'];

        // Add data rows
        $csvData = array_merge($csvData, $exportData['data']);

        // Convert to CSV string
        $csvContent = '';
        foreach ($csvData as $row) {
            $csvContent .= implode(',', array_map(function ($field) {
                // Escape fields containing commas or quotes
                if (strpos($field, ',') !== false || strpos($field, '"') !== false || strpos($field, "\n") !== false) {
                    return '"' . str_replace('"', '""', $field) . '"';
                }
                return $field;
            }, $row)) . "\n";
        }

        // Return CSV response
        return response($csvContent, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }

    /**
     * Export the index view walks as an Excel file
     */
    public function exportIndex(Request $request)
    {
        // This would need a separate export class for the index format
        // For now, we'll just redirect back or implement later
        return back()->with('info', 'Index export not yet implemented');
    }
}
