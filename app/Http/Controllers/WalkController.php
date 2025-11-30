<?php

namespace App\Http\Controllers;

use App\Models\Walk;
use App\Models\Subcell;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalkController extends Controller
{
    public function index(Request $request)
    {
        // Filters
        $subcellId = $request->input('subcell');
        $lead = $request->input('lead');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $status = $request->input('status');

        // Start with the base query
        $walksQuery = Walk::with('subcell');

        // Apply role-based filtering
        if (Auth::user()->isLead()) {
            // Lead users can only see their own walks
            $walksQuery->where('lead', Auth::user()->name);

            // For leads, only allow subcell filter (can't filter by lead since they only see their own)
            $walksQuery->when($subcellId, function($q) use ($subcellId) {
                $q->where('subcell_id', $subcellId);
            });

            // For leads, don't show lead filter (pointless since they only see their own)
            // But still allow date and status filters
            $walksQuery->when($status, function($q) use ($status) {
                $q->where('status', $status);
            })
            ->when($startDate, function($q) use ($startDate) {
                $q->whereDate('slot', '>=', $startDate);
            })
            ->when($endDate, function($q) use ($endDate) {
                $q->whereDate('slot', '<=', $endDate);
            });
        } else {
            // Coordinators and admins can see all walks with all filters
            $walksQuery->when($subcellId, function($q) use ($subcellId) {
                $q->where('subcell_id', $subcellId);
            })
            ->when($lead, function($q) use ($lead) {
                $q->where('lead', $lead);
            })
            ->when($status, function($q) use ($status) {
                $q->where('status', $status);
            })
            ->when($startDate, function($q) use ($startDate) {
                $q->whereDate('slot', '>=', $startDate);
            })
            ->when($endDate, function($q) use ($endDate) {
                $q->whereDate('slot', '<=', $endDate);
            });
        }

        $walks = $walksQuery->orderBy('slot', 'desc')->get();

        // Filter lists - use sort by subcell
        $subcells = Subcell::sortBySubcell()->get();

        // For leads, only show their own name in the lead filter (though it won't be shown in the UI)
        // For coordinators/admins, show all leads
        if (Auth::user()->isLead()) {
            $leads = collect([Auth::user()->name])->sort();
        } else {
            $leads = Walk::select('lead')->distinct()->pluck('lead')->sort();
        }

        return view('walks.index', compact('walks', 'subcells', 'leads'));
    }

    public function create()
    {
        return view('walks.create', [
            'subcells' => Subcell::sortBySubcell()->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subcell_id' => 'required|exists:subcells,id',
            'lead' => 'required|string|max:100',
            'slot' => 'required|date',
            'grouplink' => 'required|url|max:2083',
            'status' => 'required|in:COMPLETED,MISSED,PENDING,REJECTED,FORWARDED',
        ]);

        // Check for unique constraint: lead + slot must be unique
        $existingWalk = Walk::where('lead', $validated['lead'])
                           ->where('slot', $validated['slot'])
                           ->first();

        if ($existingWalk) {
            return back()
                ->withInput()
                ->withErrors(['slot' => 'A walk with this lead and slot already exists.']);
        }

        // Set default status to PENDING if not specified
        $validated['status'] = $validated['status'] ?? 'PENDING';

        Walk::create($validated);
        return redirect()->route('walks.index')->with('success', 'Walk created successfully.');
    }

    public function show(Walk $walk)
    {
        return view('walks.show', compact('walk'));
    }

    public function edit(Walk $walk)
    {
        $subcells = Subcell::sortBySubcell()->get();
        return view('walks.edit', compact('walk', 'subcells'));
    }

    public function update(Request $request, Walk $walk)
    {
        $validated = $request->validate([
            'subcell_id' => 'required|exists:subcells,id',
            'lead' => 'required|string|max:100',
            'slot' => 'required|date',
            'grouplink' => 'required|url|max:2083',
            'status' => 'required|in:COMPLETED,MISSED,PENDING,REJECTED,FORWARDED',
        ]);

        // Check for unique constraint: lead + slot must be unique (excluding current walk)
        $existingWalk = Walk::where('lead', $validated['lead'])
                           ->where('slot', $validated['slot'])
                           ->where('id', '!=', $walk->id)
                           ->first();

        if ($existingWalk) {
            return back()
                ->withInput()
                ->withErrors(['slot' => 'A walk with this lead and slot already exists.']);
        }

        $walk->update($validated);
        return redirect()->route('walks.index')->with('success', 'Walk updated successfully.');
    }

    public function destroy(Walk $walk)
    {
        $walk->delete();
        return redirect()->route('walks.index')->with('success', 'Walk deleted successfully.');
    }

    // coordinator only
    public function updateStatus(Request $request, Walk $walk)
    {
        $request->validate([
            'status' => 'required|in:COMPLETED,MISSED,PENDING,REJECTED,FORWARDED'
        ]);

        $walk->update(['status' => $request->status]);

        return back()->with('success','Status updated.');
    }

    /**
     * Show the form for creating a new walk for a lead user
     */
    public function createForLead()
    {
        $subcells = Subcell::sortBySubcell()->get();
        return view('walks.create-for-lead', compact('subcells'));
    }

    /**
     * Store a new walk for a lead user
     */
    public function storeForLead(Request $request)
    {
        $validated = $request->validate([
            'subcell_id' => 'required|exists:subcells,id',
            'slot' => 'required|date',
            'grouplink' => 'required|url|max:2083',
        ]);

        // Check for unique constraint: lead + slot must be unique
        $existingWalk = Walk::where('lead', Auth::user()->name)
                           ->where('slot', $validated['slot'])
                           ->first();

        if ($existingWalk) {
            return back()
                ->withInput()
                ->withErrors(['slot' => 'A walk with this slot already exists for you.']);
        }

        // Set status to PENDING for lead-created walks
        $walkData = array_merge($validated, [
            'lead' => Auth::user()->name,
            'status' => 'PENDING'
        ]);

        Walk::create($walkData);
        return redirect()->route('home')->with('success', 'Walk scheduled successfully.');
    }

    /**
     * Show the edit form for a lead user to edit their own walk
     */
    public function editForLead(Walk $walk)
    {
        // Check if the lead user owns this walk
        if ($walk->lead !== Auth::user()->name) {
            abort(403, 'You can only edit your own walks.');
        }

        $subcells = Subcell::sortBySubcell()->get();
        return view('walks.edit', compact('walk', 'subcells'));
    }

    /**
     * Update a walk for a lead user
     */
    public function updateForLead(Request $request, Walk $walk)
    {
        // Check if the lead user owns this walk
        if ($walk->lead !== Auth::user()->name) {
            abort(403, 'You can only edit your own walks.');
        }

        $validated = $request->validate([
            'subcell_id' => 'required|exists:subcells,id',
            'slot' => 'required|date',
            'grouplink' => 'required|url|max:2083',
        ]);

        // Check for unique constraint: lead + slot must be unique (excluding current walk)
        $existingWalk = Walk::where('lead', Auth::user()->name)
                           ->where('slot', $validated['slot'])
                           ->where('id', '!=', $walk->id)
                           ->first();

        if ($existingWalk) {
            return back()
                ->withInput()
                ->withErrors(['slot' => 'A walk with this slot already exists for you.']);
        }

        // Keep the original lead and status for lead-created walks
        $walkData = array_merge($validated, [
            'lead' => Auth::user()->name,
            'status' => $walk->status // Preserve the original status
        ]);

        $walk->update($walkData);
        return redirect()->route('home')->with('success', 'Walk updated successfully.');
    }
}
