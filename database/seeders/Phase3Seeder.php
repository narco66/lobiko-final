<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\CommissionRule;
use App\Models\Dispensation;
use App\Models\InsuranceClaim;
use App\Models\InsuranceMember;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\LabOrder;
use App\Models\LabResult;
use App\Models\Medecin;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\RevenueSharing;
use App\Models\Structure;
use App\Models\SupportTicket;
use App\Models\SupportMessage;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class Phase3Seeder extends Seeder
{
    public function run(): void
    {
        // ------------------------------------------------------------------
        // Commission rules (global defaults)
        // ------------------------------------------------------------------
        $rules = [
            ['name' => 'Consultation standard',       'type' => 'consultation',     'platform_rate' => 10, 'provider_rate' => 90],
            ['name' => 'Téléconsultation',             'type' => 'teleconsultation', 'platform_rate' => 15, 'provider_rate' => 85],
            ['name' => 'Pharmacie',                    'type' => 'pharmacy',         'platform_rate' => 5,  'provider_rate' => 95],
            ['name' => 'Laboratoire',                  'type' => 'lab',              'platform_rate' => 8,  'provider_rate' => 92],
        ];

        foreach ($rules as $r) {
            CommissionRule::firstOrCreate(['name' => $r['name']], array_merge($r, ['is_active' => true]));
        }

        // ------------------------------------------------------------------
        // Wallets for existing 12 test users
        // ------------------------------------------------------------------
        User::all()->each(function (User $user) {
            $user->getOrCreateWallet();
        });

        // ------------------------------------------------------------------
        // Structures
        // ------------------------------------------------------------------
        $patientUser = User::whereEmail('patient@lobiko.cg')->first();
        $medecinUser = User::whereEmail('medecin@lobiko.cg')->first();
        $structUser  = User::whereEmail('structure@lobiko.cg')->first();
        $laboUser    = User::whereEmail('labo@lobiko.cg')->first();
        $pharmacieUser = User::whereEmail('pharmacie@lobiko.cg')->first();
        $assuranceUser = User::whereEmail('assurance@lobiko.cg')->first();

        $clinique = Structure::firstOrCreate(['user_id' => $structUser->id], [
            'uuid'             => Str::uuid(),
            'name'             => 'Clinique Santé Plus',
            'type'             => 'clinique',
            'registration_number' => 'CLI-00001',
            'phone'            => '+242060000001',
            'email'            => 'contact@santeplus.cg',
            'city'             => 'Brazzaville',
            'address'          => 'Avenue de l\'Indépendance, Brazzaville',
            'status'           => 'approved',
            'approved_at'      => now(),
        ]);

        $laboratoire = Structure::firstOrCreate(['user_id' => $laboUser->id], [
            'uuid'             => Str::uuid(),
            'name'             => 'Laboratoire BioAnalyse',
            'type'             => 'laboratoire',
            'registration_number' => 'LAB-00001',
            'phone'            => '+242060000002',
            'email'            => 'contact@bioanalyse.cg',
            'city'             => 'Brazzaville',
            'address'          => 'Avenue des Trois-Martyrs, Brazzaville',
            'status'           => 'approved',
            'approved_at'      => now(),
        ]);

        $pharmacie = Structure::firstOrCreate(['user_id' => $pharmacieUser->id], [
            'uuid'             => Str::uuid(),
            'name'             => 'Pharmacie du Centre',
            'type'             => 'pharmacie',
            'registration_number' => 'PHA-00001',
            'phone'            => '+242060000003',
            'email'            => 'contact@pharmaciecentre.cg',
            'city'             => 'Brazzaville',
            'address'          => 'Centre-ville, Brazzaville',
            'status'           => 'approved',
            'approved_at'      => now(),
        ]);

        $assurance = Structure::firstOrCreate(['user_id' => $assuranceUser->id], [
            'uuid'             => Str::uuid(),
            'name'             => 'Mutuelle Santé Congo',
            'type'             => 'assurance',
            'registration_number' => 'ASS-00001',
            'phone'            => '+242060000004',
            'email'            => 'contact@msc.cg',
            'city'             => 'Brazzaville',
            'address'          => 'Rue Emile Zola, Brazzaville',
            'status'           => 'approved',
            'approved_at'      => now(),
        ]);

        // ------------------------------------------------------------------
        // Médecin
        // ------------------------------------------------------------------
        $medecin = Medecin::firstOrCreate(['user_id' => $medecinUser->id], [
            'uuid'                 => Str::uuid(),
            'structure_id'         => $clinique->id,
            'first_name'           => 'Jean-Baptiste',
            'last_name'            => 'Mouanda',
            'specialty'            => 'Médecine générale',
            'license_number'       => 'MED-12345',
            'phone'                => '+242060000005',
            'city'                 => 'Brazzaville',
            'consultation_fee'     => 10000,
            'teleconsultation_fee' => 5000,
            'status'               => 'approved',
            'is_available'         => true,
            'approved_at'          => now(),
        ]);

        // ------------------------------------------------------------------
        // Patient
        // ------------------------------------------------------------------
        $patient = Patient::firstOrCreate(['user_id' => $patientUser->id], [
            'uuid'       => Str::uuid(),
            'first_name' => 'Marie',
            'last_name'  => 'Loemba',
            'birth_date' => '1990-06-15',
            'gender'     => 'F',
            'phone'      => '+242060000006',
            'blood_group'=> 'O+',
            'city'       => 'Brazzaville',
            'status'     => 'active',
        ]);

        // ------------------------------------------------------------------
        // Insurance member
        // ------------------------------------------------------------------
        InsuranceMember::firstOrCreate(['patient_id' => $patient->id], [
            'uuid'             => Str::uuid(),
            'structure_id'     => $assurance->id,
            'member_number'    => 'MSC-' . $patient->id . '-2024',
            'plan_name'        => 'Couverture Standard',
            'coverage_percent' => 80,
            'annual_limit'     => 500000,
            'valid_from'       => '2024-01-01',
            'valid_until'      => '2026-12-31',
            'status'           => 'active',
        ]);

        // ------------------------------------------------------------------
        // Appointment → Consultation → Prescription
        // ------------------------------------------------------------------
        $appointment = Appointment::firstOrCreate(
            ['patient_id' => $patient->id, 'medecin_id' => $medecin->id],
            [
                'uuid'         => Str::uuid(),
                'structure_id' => $clinique->id,
                'scheduled_at' => now()->subDays(5),
                'type'         => 'consultation',
                'status'       => 'completed',
                'confirmed_at' => now()->subDays(6),
            ]
        );

        $consultation = \App\Models\Consultation::firstOrCreate(
            ['appointment_id' => $appointment->id],
            [
                'uuid'            => Str::uuid(),
                'patient_id'      => $patient->id,
                'medecin_id'      => $medecin->id,
                'chief_complaint' => 'Fièvre et maux de tête depuis 3 jours',
                'diagnosis'       => 'Paludisme simple',
                'treatment_plan'  => 'Coartem 6 comprimés, Paracétamol 1g',
                'status'          => 'completed',
                'started_at'      => now()->subDays(5)->setTime(9, 0),
                'ended_at'        => now()->subDays(5)->setTime(9, 30),
            ]
        );

        $prescription = Prescription::firstOrCreate(
            ['consultation_id' => $consultation->id],
            [
                'uuid'        => Str::uuid(),
                'number'      => 'ORD-' . strtoupper(Str::random(6)),
                'patient_id'  => $patient->id,
                'medecin_id'  => $medecin->id,
                'status'      => 'active',
                'valid_until' => now()->addDays(30)->format('Y-m-d'),
            ]
        );

        if ($prescription->items()->count() === 0) {
            $prescription->items()->createMany([
                ['medication_name' => 'Coartem',     'dosage' => '80/480mg', 'frequency' => '2×/jour', 'duration' => '3 jours', 'quantity' => 6],
                ['medication_name' => 'Paracétamol', 'dosage' => '1g',       'frequency' => '3×/jour', 'duration' => '5 jours', 'quantity' => 15],
            ]);
        }

        // ------------------------------------------------------------------
        // Lab order
        // ------------------------------------------------------------------
        $labOrder = LabOrder::firstOrCreate(
            ['consultation_id' => $consultation->id],
            [
                'uuid'          => Str::uuid(),
                'number'        => 'LAB-' . strtoupper(Str::random(6)),
                'patient_id'    => $patient->id,
                'medecin_id'    => $medecin->id,
                'structure_id'  => $laboratoire->id,
                'analyses'      => ['NFS', 'Goutte épaisse', 'Glycémie'],
                'priority'      => 'urgent',
                'status'        => 'completed',
                'received_at'   => now()->subDays(5),
                'completed_at'  => now()->subDays(4),
            ]
        );

        if ($labOrder->results()->count() === 0) {
            $labOrder->results()->createMany([
                ['uuid' => Str::uuid(), 'patient_id' => $patient->id, 'structure_id' => $laboratoire->id, 'analysis_name' => 'NFS',           'result_value' => 'Hb: 11.2 g/dL', 'flag' => 'L', 'status' => 'validated', 'validated_at' => now()->subDays(4)],
                ['uuid' => Str::uuid(), 'patient_id' => $patient->id, 'structure_id' => $laboratoire->id, 'analysis_name' => 'Goutte épaisse', 'result_value' => 'Positif (++)',   'flag' => 'H', 'status' => 'validated', 'validated_at' => now()->subDays(4)],
                ['uuid' => Str::uuid(), 'patient_id' => $patient->id, 'structure_id' => $laboratoire->id, 'analysis_name' => 'Glycémie',       'result_value' => '4.8 mmol/L',    'flag' => 'N', 'status' => 'validated', 'validated_at' => now()->subDays(4)],
            ]);
        }

        // ------------------------------------------------------------------
        // Invoice + Payment
        // ------------------------------------------------------------------
        $invoice = Invoice::firstOrCreate(
            ['appointment_id' => $appointment->id],
            [
                'uuid'               => Str::uuid(),
                'number'             => lobiko_invoice_number((int)(Invoice::max('id') ?? 0) + 1),
                'patient_id'         => $patient->id,
                'medecin_id'         => $medecin->id,
                'structure_id'       => $clinique->id,
                'subtotal'           => 10000,
                'discount'           => 0,
                'insurance_coverage' => 8000,
                'total'              => 10000,
                'amount_paid'        => 10000,
                'amount_due'         => 0,
                'status'             => 'paid',
                'paid_at'            => now()->subDays(5),
            ]
        );

        if ($invoice->items()->count() === 0) {
            $invoice->items()->create([
                'description' => 'Consultation - Médecine générale',
                'type'        => 'service',
                'quantity'    => 1,
                'unit_price'  => 10000,
                'total_price' => 10000,
            ]);
        }

        $payment = Payment::firstOrCreate(
            ['payable_type' => Invoice::class, 'payable_id' => $invoice->id],
            [
                'uuid'              => Str::uuid(),
                'reference'         => 'PAY-' . strtoupper(Str::random(8)),
                'payer_id'          => $patientUser->id,
                'amount'            => 10000,
                'currency'          => 'XAF',
                'gateway'           => 'mtn_money',
                'gateway_reference' => 'MTN-' . fake()->numerify('##########'),
                'status'            => 'completed',
                'paid_at'           => now()->subDays(5),
            ]
        );

        // ------------------------------------------------------------------
        // Support ticket
        // ------------------------------------------------------------------
        SupportTicket::firstOrCreate(
            ['user_id' => $patientUser->id, 'subject' => 'Problème de paiement en ligne'],
            [
                'uuid'        => Str::uuid(),
                'number'      => 'TKT-000001',
                'description' => 'J\'ai tenté de payer ma consultation via MTN Money mais la transaction a échoué.',
                'category'    => 'payment',
                'priority'    => 'normal',
                'status'      => 'resolved',
                'resolved_at' => now()->subDays(2),
            ]
        );

        $this->command->info('Phase 3 seeder complete — representative data created.');
    }
}
