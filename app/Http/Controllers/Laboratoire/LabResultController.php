<?php

namespace App\Http\Controllers\Laboratoire;

use App\Http\Controllers\Controller;
use App\Models\LabOrder;
use App\Models\LabResult;
use App\Notifications\LabResultsReadyNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LabResultController extends Controller
{
    public function index(Request $request)
    {
        $structure = auth()->user()->structure;

        $results = LabResult::with(['labOrder', 'patient'])
            ->when($structure, fn($q) => $q->where('structure_id', $structure->id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->flag, fn($q) => $q->where('flag', $request->flag))
            ->latest()
            ->paginate(20);

        return view('laboratoire.results.index', compact('results'));
    }

    public function create(Request $request)
    {
        $order = null;
        if ($request->order_id) {
            $order = LabOrder::with(['patient'])->findOrFail($request->order_id);
        }

        return view('laboratoire.results.create', compact('order'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lab_order_id'    => ['required', 'exists:lab_orders,id'],
            'results'         => ['required', 'array', 'min:1'],
            'results.*.analysis_name' => ['required', 'string'],
            'results.*.result_value'  => ['nullable', 'string'],
            'results.*.unit'          => ['nullable', 'string', 'max:30'],
            'results.*.reference_range' => ['nullable', 'string'],
            'results.*.flag'          => ['nullable', 'in:N,H,L,C'],
            'results.*.interpretation'=> ['nullable', 'string'],
        ]);

        $order     = LabOrder::findOrFail($validated['lab_order_id']);
        $structure = auth()->user()->structure;

        foreach ($validated['results'] as $item) {
            LabResult::create(array_merge($item, [
                'uuid'        => Str::uuid(),
                'lab_order_id'=> $order->id,
                'patient_id'  => $order->patient_id,
                'structure_id'=> $structure?->id ?? $order->structure_id,
                'status'      => 'pending',
            ]));
        }

        $order->update(['status' => 'completed', 'completed_at' => now()]);

        $order->patient?->user?->notify(new LabResultsReadyNotification($order));

        return redirect()->route('laboratoire.orders.index')->with('success', 'Résultats enregistrés.');
    }

    public function show(LabResult $result)
    {
        $result->load(['labOrder.patient', 'labOrder.medecin']);

        return view('laboratoire.results.show', compact('result'));
    }

    public function validate_result(LabResult $result)
    {
        $result->update([
            'status'       => 'validated',
            'validated_by' => auth()->id(),
            'validated_at' => now(),
        ]);

        return back()->with('success', 'Résultat validé.');
    }
}
