<?php

namespace App\Http\Controllers\Regulateur;

use App\Http\Controllers\Controller;
use App\Models\Structure;
use Illuminate\Http\Request;

class StructureController extends Controller
{
    public function index(Request $request)
    {
        $structures = Structure::with('user')
            ->when($request->search, fn($q) => $q
                ->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('city', 'like', '%'.$request->search.'%')
            )
            ->when($request->type,   fn($q) => $q->where('type', $request->type))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->withCount(['medecins', 'appointments'])
            ->latest()
            ->paginate(25);

        $stats = [
            'total'    => Structure::count(),
            'approved' => Structure::where('status', 'approved')->count(),
            'pending'  => Structure::where('status', 'pending')->count(),
            'suspended'=> Structure::where('status', 'suspended')->count(),
        ];

        $types = Structure::distinct()->orderBy('type')->pluck('type')->filter();

        return view('regulateur.structures.index', compact('structures', 'stats', 'types'));
    }
}
