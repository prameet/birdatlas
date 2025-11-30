<?php

namespace App\Exports;

use App\Models\Walk;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class WalksExport implements FromCollection, WithHeadings
{
    protected $filters;
    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $q = Walk::with('subcell');

        if (!empty($this->filters['cluster'])) {
            $q->whereHas('subcell', fn($qq) =>
                $qq->where('cluster', $this->filters['cluster'])
            );
        }

        if (!empty($this->filters['subcell'])) {
            $q->where('subcell_id', $this->filters['subcell']);
        }

        if (!empty($this->filters['lead'])) {
            $q->where('lead', $this->filters['lead']);
        }

        if (!empty($this->filters['status'])) {
            $q->where('status', $this->filters['status']);
        }

        $rows = $q->get()->map(function($w){
            return [
                'Subcell Name' => $w->subcell?->cellname,
                'Lead' => $w->lead,
                'Slot' => $w->slot,
                'Link' => $w->grouplink,
                'Status' => $w->status,
            ];
        });

        return new Collection($rows);
    }

    public function headings(): array
    {
        return [
            'Subcell Name', 'Lead', 'Slot', 'Link', 'Status'
        ];
    }
}
