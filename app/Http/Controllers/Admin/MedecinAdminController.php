<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medecin;
use Illuminate\Http\Request;

class MedecinAdminController extends Controller
{
    public function index(Request $request)
    {
        $medecins = Medecin::with(['user', 'structure'])
            ->when($request->search, fn($q) => $q
                ->where('first_name', 'like', '%'.$request->search.'%')
                ->orWhere('last_name',  'like', '%'.$request->search.'%')
                ->orWhere('specialty',  'like', '%'.$request->search.'%')
            )
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->city,   fn($q) => $q->where('city', $request->city))
            ->latest()
            ->paginate(25);

        $stats = [
            'total'    => Medecin::count(),
            'approved' => Medecin::where('status', 'approved')->count(),
            'pending'  => Medecin::where('status', 'pending')->count(),
        ];

        return view('admin.medecins.index', compact('medecins', 'stats'));
    }

    public function approve(Medecin $medecin)
    {
        $medecin->update(['status' => 'approved', 'approved_at' => now()]);
        return back()->with('success', 'Médecin approuvé.');
    }

    public function suspend(Medecin $medecin)
    {
        $medecin->update(['status' => 'suspended']);
        return back()->with('success', 'Médecin suspendu.');
    }
}
