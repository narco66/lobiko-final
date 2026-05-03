<?php

namespace App\Http\Controllers\Pharmacie;

use App\Http\Controllers\Controller;
use App\Models\Dispensation;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DispensationController extends Controller
{
    public function index(Request $request)
    {
        $structure = auth()->user()->structure;

        $dispensations = Dispensation::with(['prescription.patient', 'prescription.items'])
            ->when($structure, fn($q) => $q->where('structure_id', $structure->id))
            ->latest()
            ->paginate(20);

        return view('pharmacie.dispensations.index', compact('dispensations'));
    }

    public function create(Request $request)
    {
        $prescription = null;
        if ($request->prescription_id) {
            $prescription = Prescription::with(['patient', 'items'])->findOrFail($request->prescription_id);
        }

        return view('pharmacie.dispensations.create', compact('prescription'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'prescription_id'  => ['required', 'exists:prescriptions,id'],
            'items_dispensed'  => ['required', 'array', 'min:1'],
            'items_dispensed.*.medication_name' => ['required', 'string'],
            'items_dispensed.*.quantity'        => ['required', 'integer', 'min:1'],
            'items_dispensed.*.unit_price'      => ['required', 'integer', 'min:0'],
            'notes'            => ['nullable', 'string'],
        ]);

        $prescription = Prescription::findOrFail($validated['prescription_id']);
        $structure    = auth()->user()->structure;
        $items        = $validated['items_dispensed'];
        $totalAmount  = collect($items)->sum(fn($i) => $i['quantity'] * $i['unit_price']);

        Dispensation::create([
            'uuid'            => Str::uuid(),
            'prescription_id' => $prescription->id,
            'patient_id'      => $prescription->patient_id,
            'structure_id'    => $structure?->id,
            'dispensed_by'    => auth()->id(),
            'status'          => 'complete',
            'items_dispensed' => $items,
            'total_amount'    => $totalAmount,
            'notes'           => $validated['notes'] ?? null,
            'dispensed_at'    => now(),
        ]);

        $prescription->update(['status' => 'dispensed', 'dispensed_at' => now()]);

        return redirect()->route('pharmacie.dispensations.index')
            ->with('success', 'Dispensation enregistrée avec succès.');
    }

    public function show(Dispensation $dispensation)
    {
        $dispensation->load(['prescription.patient', 'prescription.items', 'prescription.medecin']);

        return view('pharmacie.dispensations.show', compact('dispensation'));
    }
}
