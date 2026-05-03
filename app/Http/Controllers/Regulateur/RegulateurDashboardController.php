<?php

namespace App\Http\Controllers\Regulateur;

use App\Http\Controllers\Controller;
use App\Models\Medecin;
use App\Models\Structure;
use App\Models\Appointment;
use App\Models\Consultation;

class RegulateurDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'medecins_total'    => Medecin::count(),
            'medecins_approved' => Medecin::where('status', 'approved')->count(),
            'medecins_pending'  => Medecin::where('status', 'pending')->count(),
            'structures_total'  => Structure::count(),
            'structures_approved' => Structure::where('status', 'approved')->count(),
            'consultations_month' => Consultation::whereMonth('started_at', now()->month)->count(),
            'appointments_today'  => Appointment::whereDate('scheduled_at', today())->count(),
        ];

        $pendingMedecins   = Medecin::with('user')->where('status', 'pending')->latest()->limit(5)->get();
        $pendingStructures = Structure::where('status', 'pending')->latest()->limit(5)->get();

        return view('regulateur.dashboard', compact('stats', 'pendingMedecins', 'pendingStructures'));
    }
}
