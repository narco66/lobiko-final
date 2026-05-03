<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PatientController extends Controller
{
    public function index()
    {
        return view('agent.patients.index');
    }

    public function create()
    {
        return view('agent.patients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'      => ['required', 'string', 'max:100'],
            'last_name'       => ['required', 'string', 'max:100'],
            'email'           => ['required', 'email', 'unique:users,email'],
            'phone'           => ['nullable', 'string', 'max:20'],
            'birth_date'      => ['nullable', 'date'],
            'gender'          => ['nullable', 'in:M,F'],
            'blood_group'     => ['nullable', 'string'],
            'city'            => ['nullable', 'string'],
            'address'         => ['nullable', 'string'],
            'insurance_number'=> ['nullable', 'string'],
            'emergency_name'  => ['nullable', 'string'],
            'emergency_phone' => ['nullable', 'string'],
        ]);

        $tempPassword = Str::random(10);

        $user = User::create([
            'name'              => $validated['first_name'].' '.$validated['last_name'],
            'email'             => $validated['email'],
            'password'          => Hash::make($tempPassword),
            'email_verified_at' => now(),
        ]);

        $user->assignRole('patient');

        Patient::create([
            'uuid'             => Str::uuid(),
            'user_id'          => $user->id,
            'first_name'       => $validated['first_name'],
            'last_name'        => $validated['last_name'],
            'phone'            => $validated['phone'] ?? null,
            'birth_date'       => $validated['birth_date'] ?? null,
            'gender'           => $validated['gender'] ?? null,
            'blood_group'      => $validated['blood_group'] ?? null,
            'city'             => $validated['city'] ?? null,
            'address'          => $validated['address'] ?? null,
            'insurance_number' => $validated['insurance_number'] ?? null,
            'emergency_name'   => $validated['emergency_name'] ?? null,
            'emergency_phone'  => $validated['emergency_phone'] ?? null,
            'status'           => 'active',
        ]);

        return redirect()->route('agent.patients.index')
            ->with('success', 'Patient enregistré. Mot de passe temporaire : '.$tempPassword);
    }

    public function show($id)
    {
        $patient = Patient::with('user')->findOrFail($id);

        return view('agent.patients.show', compact('patient'));
    }

    public function edit($id)
    {
        $patient = Patient::findOrFail($id);

        return view('agent.patients.edit', compact('patient'));
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('agent.patients.index');
    }

    public function destroy($id)
    {
        return redirect()->route('agent.patients.index');
    }
}
