<?php

namespace App\Http\Controllers\Medecin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;

class MedecinDashboardController extends Controller
{
    public function index()
    {
        $medecin = auth()->user()->medecin;

        if (!$medecin) {
            return view('medecin.dashboard', [
                'medecin'          => null,
                'todayCount'       => 0,
                'monthConsult'     => 0,
                'patientCount'     => 0,
                'monthRevenue'     => 0,
                'todayAppointments'=> collect(),
                'pendingCount'     => 0,
            ]);
        }

        $todayCount   = $medecin->appointments()->whereDate('scheduled_at', today())->whereIn('status', ['confirmed','pending'])->count();
        $monthConsult = $medecin->consultations()->whereMonth('created_at', now()->month)->count();
        $patientCount = $medecin->appointments()->distinct('patient_id')->count('patient_id');
        $monthRevenue = $medecin->invoices()->whereMonth('created_at', now()->month)->where('status', 'paid')->sum('total');
        $pendingCount = $medecin->appointments()->where('status', 'pending')->count();

        $todayAppointments = $medecin->appointments()
            ->with('patient')
            ->whereDate('scheduled_at', today())
            ->whereIn('status', ['confirmed','pending'])
            ->orderBy('scheduled_at')
            ->get();

        return view('medecin.dashboard', compact(
            'medecin', 'todayCount', 'monthConsult',
            'patientCount', 'monthRevenue', 'pendingCount', 'todayAppointments'
        ));
    }
}
