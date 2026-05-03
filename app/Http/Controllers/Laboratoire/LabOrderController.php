<?php

namespace App\Http\Controllers\Laboratoire;

use App\Http\Controllers\Controller;
use App\Models\LabOrder;
use Illuminate\Http\Request;

class LabOrderController extends Controller
{
    private function structure()
    {
        return auth()->user()->structure;
    }

    public function index(Request $request)
    {
        $structure = $this->structure();

        $orders = LabOrder::with(['patient', 'medecin'])
            ->when($structure, fn($q) => $q->where('structure_id', $structure->id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->priority, fn($q) => $q->where('priority', $request->priority))
            ->when($request->search, fn($q) => $q->where(fn($s) =>
                $s->where('number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('patient', fn($p) => $p->where('first_name', 'like', '%' . $request->search . '%')->orWhere('last_name', 'like', '%' . $request->search . '%'))
            ))
            ->latest()
            ->paginate(20);

        return view('laboratoire.orders.index', compact('orders', 'structure'));
    }

    public function show(LabOrder $order)
    {
        $structure = $this->structure();
        if ($structure) {
            abort_unless($order->structure_id === $structure->id, 403);
        }

        $order->load(['patient', 'medecin', 'results']);

        return view('laboratoire.orders.show', compact('order'));
    }

    public function accept(LabOrder $order)
    {
        abort_unless(in_array($order->status, ['pending']), 422);
        $order->update(['status' => 'in_progress', 'received_at' => now()]);

        return back()->with('success', 'Demande prise en charge.');
    }
}
