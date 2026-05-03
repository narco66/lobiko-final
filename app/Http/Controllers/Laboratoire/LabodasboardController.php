<?php

namespace App\Http\Controllers\Laboratoire;

use App\Http\Controllers\Controller;
use App\Models\LabOrder;
use App\Models\LabResult;

class LabodasboardController extends Controller
{
    public function index()
    {
        $structure = auth()->user()->structure;

        $pendingOrders   = LabOrder::when($structure, fn($q) => $q->where('structure_id', $structure->id))->where('status', 'pending')->count();
        $inProgressOrders= LabOrder::when($structure, fn($q) => $q->where('structure_id', $structure->id))->where('status', 'in_progress')->count();
        $todayCompleted  = LabOrder::when($structure, fn($q) => $q->where('structure_id', $structure->id))->where('status', 'completed')->whereDate('completed_at', today())->count();
        $urgentOrders    = LabOrder::when($structure, fn($q) => $q->where('structure_id', $structure->id))->where('priority', 'urgent')->whereIn('status', ['pending','in_progress'])->count();

        $recentOrders = LabOrder::with(['patient', 'medecin'])
            ->when($structure, fn($q) => $q->where('structure_id', $structure->id))
            ->latest()
            ->limit(8)
            ->get();

        return view('laboratoire.dashboard', compact(
            'pendingOrders', 'inProgressOrders', 'todayCompleted', 'urgentOrders', 'recentOrders', 'structure'
        ));
    }
}
