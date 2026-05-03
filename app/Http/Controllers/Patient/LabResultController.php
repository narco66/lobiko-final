<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\LabOrder;
use App\Models\LabResult;

class LabResultController extends Controller
{
    public function index()
    {
        $patient = auth()->user()->patient;

        if (!$patient) {
            return view('patient.lab-results.index', ['orders' => collect(), 'patient' => null]);
        }

        $orders = $patient->labOrders()
            ->with(['results', 'medecin', 'structure'])
            ->latest()
            ->paginate(15);

        return view('patient.lab-results.index', compact('orders', 'patient'));
    }

    public function show(LabOrder $order)
    {
        abort_unless(auth()->user()->patient?->id === $order->patient_id, 403);
        $order->load(['results', 'medecin', 'structure']);

        return view('patient.lab-results.show', compact('order'));
    }
}
