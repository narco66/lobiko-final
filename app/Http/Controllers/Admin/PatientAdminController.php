<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientAdminController extends Controller
{
    public function index(Request $request)
    {
        $patients = Patient::with('user')
            ->when($request->search, fn($q) => $q
                ->where('first_name', 'like', '%'.$request->search.'%')
                ->orWhere('last_name',  'like', '%'.$request->search.'%')
                ->orWhereHas('user',   fn($u) => $u->where('email', 'like', '%'.$request->search.'%'))
            )
            ->when($request->city,   fn($q) => $q->where('city', $request->city))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->withCount(['appointments', 'prescriptions'])
            ->latest()
            ->paginate(25);

        $stats = [
            'total'  => Patient::count(),
            'active' => Patient::where('status', 'active')->count(),
        ];

        $cities = Patient::distinct()->orderBy('city')->pluck('city')->filter();

        return view('admin.patients.index', compact('patients', 'stats', 'cities'));
    }

    public function suspend(Patient $patient)
    {
        $patient->update(['status' => 'suspended']);
        return back()->with('success', 'Patient suspendu.');
    }

    public function activate(Patient $patient)
    {
        $patient->update(['status' => 'active']);
        return back()->with('success', 'Patient activé.');
    }
}
