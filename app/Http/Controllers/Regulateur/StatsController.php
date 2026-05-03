<?php

namespace App\Http\Controllers\Regulateur;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Medecin;
use App\Models\Patient;
use App\Models\Structure;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function index()
    {
        $stats = [
            'patients'          => Patient::count(),
            'medecins'          => Medecin::where('status', 'approved')->count(),
            'structures'        => Structure::where('status', 'approved')->count(),
            'appointments_total'=> Appointment::count(),
            'consultations_total'=> Consultation::count(),
            'appointments_month' => Appointment::whereMonth('scheduled_at', now()->month)->count(),
        ];

        $appointmentsByMonth = DB::table('appointments')
            ->selectRaw("strftime('%m', scheduled_at) as month, COUNT(*) as count")
            ->whereRaw("strftime('%Y', scheduled_at) = ?", [now()->year])
            ->groupByRaw("strftime('%m', scheduled_at)")
            ->orderByRaw("strftime('%m', scheduled_at)")
            ->get()
            ->pluck('count', 'month');

        $topSpecialties = DB::table('medecins')
            ->select('specialty', DB::raw('COUNT(*) as count'))
            ->where('status', 'approved')
            ->groupBy('specialty')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        $topCities = DB::table('medecins')
            ->select('city', DB::raw('COUNT(*) as count'))
            ->where('status', 'approved')
            ->groupBy('city')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        return view('regulateur.stats.index', compact('stats', 'appointmentsByMonth', 'topSpecialties', 'topCities'));
    }
}
