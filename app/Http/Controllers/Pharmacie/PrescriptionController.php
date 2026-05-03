<?php

namespace App\Http\Controllers\Pharmacie;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function index(Request $request)
    {
        $prescriptions = Prescription::with(['patient', 'medecin', 'items'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->where(fn($s) =>
                $s->where('number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('patient', fn($p) => $p
                      ->where('first_name', 'like', '%' . $request->search . '%')
                      ->orWhere('last_name', 'like', '%' . $request->search . '%')
                  )
            ))
            ->latest()
            ->paginate(20);

        return view('pharmacie.prescriptions.index', compact('prescriptions'));
    }

    public function show(Prescription $prescription)
    {
        $prescription->load(['patient', 'medecin', 'items', 'dispensations.dispenser']);

        return view('pharmacie.prescriptions.show', compact('prescription'));
    }
}
