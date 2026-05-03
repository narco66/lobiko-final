<?php

namespace App\Http\Controllers\Regulateur;

use App\Http\Controllers\Controller;
use App\Models\Medecin;
use Illuminate\Http\Request;

class MedecinController extends Controller
{
    public function index(Request $request)
    {
        $medecins = Medecin::with(['user', 'structure'])
            ->when($request->search, fn($q) => $q
                ->where('first_name', 'like', '%'.$request->search.'%')
                ->orWhere('last_name',  'like', '%'.$request->search.'%')
                ->orWhere('specialty',  'like', '%'.$request->search.'%')
            )
            ->when($request->status,    fn($q) => $q->where('status', $request->status))
            ->when($request->specialty, fn($q) => $q->where('specialty', $request->specialty))
            ->when($request->city,      fn($q) => $q->where('city', $request->city))
            ->withCount('consultations')
            ->latest()
            ->paginate(25);

        $stats = [
            'total'    => Medecin::count(),
            'approved' => Medecin::where('status', 'approved')->count(),
            'pending'  => Medecin::where('status', 'pending')->count(),
            'suspended'=> Medecin::where('status', 'suspended')->count(),
        ];

        $specialties = Medecin::distinct()->orderBy('specialty')->pluck('specialty')->filter();
        $cities      = Medecin::distinct()->orderBy('city')->pluck('city')->filter();

        return view('regulateur.medecins.index', compact('medecins', 'stats', 'specialties', 'cities'));
    }
}
