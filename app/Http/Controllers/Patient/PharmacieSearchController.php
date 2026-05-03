<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Structure;
use Illuminate\Http\Request;

class PharmacieSearchController extends Controller
{
    public function index(Request $request)
    {
        $pharmacies = Structure::where('type', 'pharmacie')
            ->where('status', 'approved')
            ->when($request->search, fn($q) => $q
                ->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('city', 'like', '%'.$request->search.'%')
            )
            ->when($request->city, fn($q) => $q->where('city', $request->city))
            ->paginate(20);

        $cities = Structure::where('type', 'pharmacie')
            ->where('status', 'approved')
            ->distinct()
            ->orderBy('city')
            ->pluck('city')
            ->filter();

        return view('patient.pharmacies.index', compact('pharmacies', 'cities'));
    }
}
