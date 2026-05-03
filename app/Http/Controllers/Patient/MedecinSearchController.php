<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Medecin;
use Illuminate\Http\Request;

class MedecinSearchController extends Controller
{
    public function index(Request $request)
    {
        $query = Medecin::with('structure')
            ->where('status', 'approved')
            ->where('is_available', true);

        if ($request->filled('specialty')) {
            $query->where('specialty', $request->specialty);
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        if ($request->filled('search')) {
            $term = '%' . $request->search . '%';
            $query->where(fn($q) => $q
                ->where('first_name', 'like', $term)
                ->orWhere('last_name', 'like', $term)
                ->orWhere('specialty', 'like', $term)
            );
        }

        $medecins    = $query->paginate(12)->withQueryString();
        $specialties = Medecin::where('status', 'approved')->distinct()->pluck('specialty')->filter()->sort()->values();
        $cities      = config('lobiko.cities', []);

        return view('patient.medecins.index', compact('medecins', 'specialties', 'cities'));
    }
}
