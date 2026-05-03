<?php

namespace App\Http\Controllers\Structure;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $structure = auth()->user()->structure;

        $appointments = Appointment::with(['medecin', 'patient'])
            ->when($structure, fn($q) => $q->where('structure_id', $structure->id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->date,   fn($q) => $q->whereDate('scheduled_at', $request->date))
            ->when($request->type,   fn($q) => $q->where('type', $request->type))
            ->latest('scheduled_at')
            ->paginate(25);

        $counts = [
            'pending'   => Appointment::when($structure, fn($q) => $q->where('structure_id', $structure->id))->where('status', 'pending')->count(),
            'confirmed' => Appointment::when($structure, fn($q) => $q->where('structure_id', $structure->id))->where('status', 'confirmed')->count(),
            'today'     => Appointment::when($structure, fn($q) => $q->where('structure_id', $structure->id))->whereDate('scheduled_at', today())->count(),
        ];

        return view('structure.appointments.index', compact('appointments', 'counts'));
    }

    public function show(Appointment $appointment)
    {
        $structure = auth()->user()->structure;

        if ($structure && $appointment->structure_id !== $structure->id) {
            abort(403);
        }

        $appointment->load(['medecin', 'patient', 'consultation', 'invoice']);

        return view('structure.appointments.show', compact('appointment'));
    }
}
