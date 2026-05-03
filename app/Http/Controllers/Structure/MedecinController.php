<?php

namespace App\Http\Controllers\Structure;

use App\Http\Controllers\Controller;
use App\Models\Medecin;
use Illuminate\Http\Request;

class MedecinController extends Controller
{
    public function index(Request $request)
    {
        $structure = auth()->user()->structure;

        $medecins = Medecin::with('user')
            ->when($structure, fn($q) => $q->where('structure_id', $structure->id))
            ->when($request->search, fn($q) => $q
                ->where('first_name', 'like', '%'.$request->search.'%')
                ->orWhere('last_name',  'like', '%'.$request->search.'%')
                ->orWhere('specialty',  'like', '%'.$request->search.'%')
            )
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->withCount('appointments')
            ->latest()
            ->paginate(20);

        return view('structure.medecins.index', compact('medecins', 'structure'));
    }

    public function show(Medecin $medecin)
    {
        $structure = auth()->user()->structure;

        if ($structure && $medecin->structure_id !== $structure->id) {
            abort(403);
        }

        $medecin->load(['user', 'appointments' => fn($q) => $q->latest()->limit(10)]);

        $stats = [
            'total_appointments' => $medecin->appointments()->count(),
            'this_month'         => $medecin->appointments()->whereMonth('scheduled_at', now()->month)->count(),
            'consultations'      => $medecin->consultations()->count(),
        ];

        return view('structure.medecins.show', compact('medecin', 'stats'));
    }
}
