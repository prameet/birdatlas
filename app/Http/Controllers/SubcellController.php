<?php

namespace App\Http\Controllers;

use App\Models\Subcell;
use Illuminate\Http\Request;

class SubcellController extends Controller
{
    public function index()
    {
        return view('subcells.index', [
            'subcells' => Subcell::sortBySubcell()->get()
        ]);
    }

    public function create()
    {
        return view('subcells.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cluster' => 'required|integer|min:1',
            'subcell' => 'required|integer|min:1|unique:subcells,subcell',
            'cellname' => 'required|string|max:100|unique:subcells,cellname',
            'place' => 'nullable|url|max:200',
            'startupcompleted' => 'integer|min:0',
        ]);

        $validated['startupcompleted'] = $validated['startupcompleted'] ?? 0;

        Subcell::create($validated);
        return redirect()->route('subcells.index')->with('success', 'Subcell created successfully.');
    }

    public function edit(Subcell $subcell)
    {
        return view('subcells.edit', compact('subcell'));
    }

    public function update(Request $request, Subcell $subcell)
    {
        $validated = $request->validate([
            'cluster' => 'required|integer|min:1',
            'subcell' => ['required', 'integer', 'min:1', 'unique:subcells,subcell,' . $subcell->id],
            'cellname' => ['required', 'string', 'max:100', 'unique:subcells,cellname,' . $subcell->id],
            'place' => 'nullable|url|max:200',
            'startupcompleted' => 'integer|min:0',
        ]);

        $validated['startupcompleted'] = $validated['startupcompleted'] ?? 0;

        $subcell->update($validated);
        return redirect()->route('subcells.index')->with('success', 'Subcell updated successfully.');
    }

    public function destroy(Subcell $subcell)
    {
        $subcell->delete();
        return back()->with('success', 'Deleted.');
    }
}
