<?php

namespace App\Http\Controllers\Medecin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Notifications\PrescriptionCreatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PrescriptionController extends Controller
{
    private function medecin()
    {
        return auth()->user()->medecin ?? abort(403);
    }

    public function index(Request $request)
    {
        $medecin = $this->medecin();

        $prescriptions = $medecin->prescriptions()
            ->with(['patient', 'items'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(20);

        return view('medecin.prescriptions.index', compact('prescriptions'));
    }

    public function create(Request $request)
    {
        $consultation = null;
        if ($request->consultation_id) {
            $consultation = Consultation::where('medecin_id', $this->medecin()->id)
                ->with('patient')
                ->findOrFail($request->consultation_id);
        }

        return view('medecin.prescriptions.create', compact('consultation'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'consultation_id' => ['nullable', 'exists:consultations,id'],
            'patient_id'      => ['required', 'exists:patients,id'],
            'valid_until'     => ['nullable', 'date', 'after:today'],
            'notes'           => ['nullable', 'string'],
            'items'           => ['required', 'array', 'min:1'],
            'items.*.medication_name' => ['required', 'string'],
            'items.*.dosage'     => ['nullable', 'string'],
            'items.*.frequency'  => ['nullable', 'string'],
            'items.*.duration'   => ['nullable', 'string'],
            'items.*.quantity'   => ['nullable', 'integer', 'min:1'],
            'items.*.instructions' => ['nullable', 'string'],
        ]);

        $medecin = $this->medecin();
        $seq     = (int)(Prescription::max('id') ?? 0) + 1;

        $prescription = Prescription::create([
            'uuid'            => Str::uuid(),
            'number'          => 'ORD-' . str_pad($seq, 6, '0', STR_PAD_LEFT),
            'patient_id'      => $validated['patient_id'],
            'medecin_id'      => $medecin->id,
            'consultation_id' => $validated['consultation_id'] ?? null,
            'status'          => 'active',
            'valid_until'     => $validated['valid_until'] ?? now()->addDays(30)->format('Y-m-d'),
            'notes'           => $validated['notes'] ?? null,
        ]);

        foreach ($validated['items'] as $item) {
            $prescription->items()->create($item + ['quantity' => $item['quantity'] ?? 1]);
        }

        $prescription->patient?->user?->notify(new PrescriptionCreatedNotification($prescription));

        return redirect()->route('medecin.prescriptions.show', $prescription)
            ->with('success', 'Ordonnance créée avec succès.');
    }

    public function show(Prescription $prescription)
    {
        abort_unless(auth()->user()->medecin?->id === $prescription->medecin_id, 403);
        $prescription->load(['patient', 'items', 'dispensations']);

        return view('medecin.prescriptions.show', compact('prescription'));
    }

    public function download(Prescription $prescription)
    {
        abort_unless(auth()->user()->medecin?->id === $prescription->medecin_id, 403);
        $prescription->load(['patient', 'medecin.structure', 'items']);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.prescription', compact('prescription'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('ordonnance-' . $prescription->number . '.pdf');
    }

    public function destroy(Prescription $prescription)
    {
        abort_unless(auth()->user()->medecin?->id === $prescription->medecin_id, 403);
        abort_unless($prescription->status === 'active', 422, 'Impossible de supprimer cette ordonnance.');

        $prescription->update(['status' => 'cancelled']);

        return redirect()->route('medecin.prescriptions.index')->with('success', 'Ordonnance annulée.');
    }
}
