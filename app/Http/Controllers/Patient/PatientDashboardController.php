<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\LabResult;
use App\Models\Prescription;

class PatientDashboardController extends Controller
{
    public function index()
    {
        $patient = auth()->user()->patient;

        if (!$patient) {
            return view('patient.dashboard', [
                'patient'          => null,
                'upcomingCount'    => 0,
                'prescriptionCount'=> 0,
                'labResultCount'   => 0,
                'unpaidAmount'     => 0,
                'nextAppointment'  => null,
            ]);
        }

        $upcomingCount     = $patient->appointments()->whereIn('status', ['pending','confirmed'])->where('scheduled_at', '>=', now())->count();
        $prescriptionCount = $patient->prescriptions()->where('status', 'active')->count();
        $labResultCount    = $patient->labResults()->where('status', 'validated')->count();
        $unpaidAmount      = $patient->invoices()->where('status', '!=', 'paid')->sum('amount_due');
        $nextAppointment   = $patient->appointments()
            ->with('medecin')
            ->whereIn('status', ['pending','confirmed'])
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->first();

        return view('patient.dashboard', compact(
            'patient', 'upcomingCount', 'prescriptionCount',
            'labResultCount', 'unpaidAmount', 'nextAppointment'
        ));
    }
}
