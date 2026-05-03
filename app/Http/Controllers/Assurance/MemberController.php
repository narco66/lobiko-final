<?php

namespace App\Http\Controllers\Assurance;

use App\Http\Controllers\Controller;
use App\Models\InsuranceMember;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $structure = auth()->user()->structure;

        $members = InsuranceMember::with('patient')
            ->when($structure, fn($q) => $q->where('structure_id', $structure->id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->where(fn($s) =>
                $s->where('member_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('patient', fn($p) => $p
                      ->where('first_name', 'like', '%' . $request->search . '%')
                      ->orWhere('last_name', 'like', '%' . $request->search . '%')
                  )
            ))
            ->latest()
            ->paginate(20);

        return view('assurance.members.index', compact('members'));
    }

    public function show(InsuranceMember $member)
    {
        $structure = auth()->user()->structure;
        if ($structure) abort_unless($member->structure_id === $structure->id, 403);

        $member->load(['patient', 'claims']);

        return view('assurance.members.show', compact('member'));
    }

    public function create()
    {
        $patients = Patient::with('user')->orderBy('last_name')->get();

        return view('assurance.members.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'       => ['required', 'exists:patients,id'],
            'plan_name'        => ['required', 'string', 'max:100'],
            'coverage_percent' => ['required', 'integer', 'min:0', 'max:100'],
            'annual_limit'     => ['nullable', 'integer', 'min:0'],
            'valid_from'       => ['required', 'date'],
            'valid_until'      => ['required', 'date', 'after:valid_from'],
        ]);

        $structure = auth()->user()->structure;
        $seq = (int)(InsuranceMember::max('id') ?? 0) + 1;

        InsuranceMember::create(array_merge($validated, [
            'uuid'         => Str::uuid(),
            'structure_id' => $structure?->id,
            'member_number'=> 'MBR-' . str_pad($seq, 6, '0', STR_PAD_LEFT),
            'status'       => 'active',
        ]));

        return redirect()->route('assurance.members.index')->with('success', 'Membre ajouté avec succès.');
    }
}
