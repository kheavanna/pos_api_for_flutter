<?php
namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class UnitController extends Controller
{
    public function index()
    {
        try {
            $units = Unit::paginate(6);
            return view('unit.index', compact('units'));
        } catch (Exception $e) {
            return redirect()->route('unit.index')->with('error', 'Failed to load units. Please try again.');
        }
    }

    public function create()
    {
        return view('unit.add');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name'   => 'required|string|max:255|unique:unit,name',
                'note'   => 'nullable|string|max:1000',
                'active' => 'nullable|boolean',
            ], [
                'name.required' => 'The unit name is required.',
                'name.unique'   => 'This unit name already exists.',
                'note.max'      => 'The note cannot exceed 1000 characters.',
            ]);

            Unit::create([
                'name'   => $request->name,
                'note'   => $request->note,
                'active' => $request->filled('active') ? 1 : 0, // Ensure boolean handling
            ]);

            return redirect()->route('unit.index')->with('success', 'Unit created successfully.');
        } catch (Exception $e) {
            return redirect()->route('unit.index')->with('error', 'Failed to create unit: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $unit = Unit::findOrFail($id);
            return view('unit.edit', compact('unit'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('unit.index')->with('error', 'Unit not found.');
        } catch (Exception $e) {
            return redirect()->route('unit.index')->with('error', 'Failed to load unit for editing.');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'name'   => 'required|string|max:255|unique:unit,name,' . $id,
                'note'   => 'nullable|string|max:1000',
                'active' => 'nullable|boolean',
            ], [
                'name.required' => 'The unit name is required.',
                'name.unique'   => 'This unit name already exists.',
                'note.max'      => 'The note cannot exceed 1000 characters.',
            ]);

            $unit = Unit::findOrFail($id);
            $unit->update([
                'name'   => $request->name,
                'note'   => $request->note,
                'active' => $request->filled('active') ? 1 : 0,
            ]);

            return redirect()->route('unit.index')->with('success', 'Unit updated successfully.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('unit.index')->with('error', 'Unit not found.');
        } catch (Exception $e) {
            return redirect()->route('unit.index')->with('error', 'Failed to update unit: ' . $e->getMessage());
        }
    }
    public function destroy($id)
    {
        try {
            $unit = Unit::findOrFail($id);
            $unit->delete();
            return redirect()->route('unit.index')->with('success', 'Unit deleted successfully.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('unit.index')->with('error', 'Unit not found.');
        } catch (Exception $e) {
            return redirect()->route('unit.index')->with('error', 'Failed to delete unit: ' . $e->getMessage());
        }
    }
}
