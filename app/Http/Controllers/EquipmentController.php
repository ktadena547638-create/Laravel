<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $equipments = Equipment::latest()->paginate(10);

        return view('equipments.index', [
            'equipments' => $equipments,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('equipments.create', [
            'statusOptions' => Equipment::STATUS_OPTIONS,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate incoming data before persisting.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'serial_number' => ['required', 'string', 'max:255', 'unique:equipments,serial_number'],
            'status' => ['required', Rule::in(Equipment::STATUS_OPTIONS)],
            'daily_rate' => ['required', 'numeric', 'min:0'],
        ]);

        Equipment::create($validated);

        return redirect()
            ->route('equipments.index')
            ->with('success', 'Equipment added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Equipment $equipment): RedirectResponse
    {
        return redirect()->route('equipments.edit', $equipment);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Equipment $equipment): View
    {
        return view('equipments.edit', [
            'equipment' => $equipment,
            'statusOptions' => Equipment::STATUS_OPTIONS,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        // Validate updates, allowing the current record to keep its serial number.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'serial_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('equipments', 'serial_number')->ignore($equipment->id),
            ],
            'status' => ['required', Rule::in(Equipment::STATUS_OPTIONS)],
            'daily_rate' => ['required', 'numeric', 'min:0'],
        ]);

        $equipment->update($validated);

        return redirect()
            ->route('equipments.index')
            ->with('success', 'Equipment updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Equipment $equipment): RedirectResponse
    {
        // Delete the selected equipment and return user feedback.
        $equipment->delete();

        return redirect()
            ->route('equipments.index')
            ->with('success', 'Equipment deleted successfully!');
    }
}
