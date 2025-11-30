<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Walk;
use App\Models\Subcell;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Try to find a home page
        $homePage = Page::active()->bySlug('home')->first();

        // Get the full planner grid data, then take a preview subset for home page
        $fullGridData = $this->getPlannerGridData($request);

        // Take preview subset (first 5 subcells) for home page
        $gridData = [
            'dates' => array_slice($fullGridData['dates'], 0, 5),
            'subcells' => $fullGridData['subcells']->take(5),
            'groupedWalks' => $fullGridData['groupedWalks'],
            'totals' => $fullGridData['totals'],
        ];

        if ($homePage) {
            // Use dynamic home page with grid data
            return view('home.index', compact('homePage', 'gridData'));
        }

        // Fall back to default welcome page
        return view('welcome');
    }

    /**
     * Get a lightweight preview version of the planner grid data for the home page
     */
    private function getPlannerGridPreview()
    {
        $tz = config('app.timezone') ?? 'UTC';

        // Get max slot date from walks
        $maxSlot = Walk::max('slot');
        $maxSlotDate = $maxSlot ? Carbon::parse($maxSlot, $tz)->toDateString() : Carbon::now($tz)->toDateString();

        // Default date range for preview (next 7 days)
        $start = Carbon::now($tz)->startOfDay();
        $end = Carbon::now($tz)->addDays(6)->endOfDay();

        // Build dates for columns (next 7 days)
        $dates = [];
        $cursor = $start->copy();
        while ($cursor->lte($end)) {
            $dates[] = [
                'date' => $cursor->format('Y-m-d'),
                'label' => $cursor->format('d M Y'),
            ];
            $cursor->addDay();
        }

        // Query walks for preview (next 7 days only)
        $walks = Walk::with('subcell')
            ->whereBetween('slot', [$start->toDateTimeString(), $end->toDateTimeString()])
            ->orderBy('slot')
            ->get();

        // Group walks by subcell_id -> date (Y-m-d) for quick lookup
        $grouped = $walks->groupBy('subcell_id')->map(function($group) {
            return $group->groupBy(function($w){
                return Carbon::parse($w->slot)->format('Y-m-d');
            });
        });

        // Load subcells for preview (first 5 active ones)
        $subcells = Subcell::orderBy('cellname')->take(5)->get();

        // Prepare totals
        $totals = [
            'completed' => 0,
            'coming_up' => 0,
            'by_date' => array_fill(0, count($dates), 0),
        ];

        // Calculate totals for preview
        foreach ($subcells as $scIndex => $subcell) {
            $completed = (int)$subcell->startupcompleted + (int)$subcell->walks()->whereIn('status',['COMPLETED','FORWARDED'])->count();
            $comingUp = (int)$subcell->walks()->whereBetween('slot', [$start->toDateTimeString(), $end->toDateTimeString()])->count();

            $totals['completed'] += $completed;
            $totals['coming_up'] += $comingUp;
        }

        foreach ($dates as $i => $d) {
            $dateKey = $d['date'];
            $count = $walks->filter(function($w) use ($dateKey){
                return Carbon::parse($w->slot)->format('Y-m-d') === $dateKey;
            })->count();
            $totals['by_date'][$i] = $count;
        }

        return [
            'dates' => $dates,
            'subcells' => $subcells,
            'groupedWalks' => $grouped,
            'totals' => $totals,
        ];
    }

    /**
     * Get the full planner grid data (same as OutputController::grid method)
     */
    private function getPlannerGridData(Request $request)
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
        $grouped = $walks->groupBy('subcell_id')->map(function($group) {
            return $group->groupBy(function($w){
                return Carbon::parse($w->slot)->format('Y-m-d');
            });
        });

        // Load subcells (respecting cluster/subcell filter) - display all subcells
        $subcellsQuery = Subcell::query();
        if ($cluster) $subcellsQuery->where('cluster', $cluster);
        if ($subcellId) $subcellsQuery->where('id', $subcellId);
        $subcells = $subcellsQuery->orderBy('cellname')->get();

        // Prepare totals
        $totals = [
            'completed' => 0,
            'coming_up' => 0,
            'by_date' => array_fill(0, count($dates), 0),
        ];

        // For Completed/ComingUp we rely on Subcell model attributes if available
        foreach ($subcells as $scIndex => $subcell) {
            // Completed defined as startupcompleted + count(COMPLETED, FORWARDED)
            $completed = (int)$subcell->startupcompleted + (int)$subcell->walks()->whereIn('status',['COMPLETED','FORWARDED'])->count();
            $comingUp = (int)$subcell->walks()->whereBetween('slot', [$start->toDateTimeString(), $end->toDateTimeString()])->count();

            $totals['completed'] += $completed;
            $totals['coming_up'] += $comingUp;
        }

        // For per-date totals use grouped walks
        foreach ($dates as $i => $d) {
            $dateKey = $d['date'];
            // count across all subcells
            $count = $walks->filter(function($w) use ($dateKey){
                return Carbon::parse($w->slot)->format('Y-m-d') === $dateKey;
            })->count();
            $totals['by_date'][$i] = $count;
        }

        return [
            'dates' => $dates,
            'subcells' => $subcells,
            'groupedWalks' => $grouped,
            'totals' => $totals,
        ];
    }
}
