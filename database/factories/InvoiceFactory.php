<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Medecin;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        $subtotal  = fake()->randomElement([5000, 10000, 15000, 20000, 25000, 30000]);
        $discount  = 0;
        $insurance = 0;
        $total     = $subtotal - $discount - $insurance;

        return [
            'uuid'               => fake()->uuid(),
            'number'             => lobiko_invoice_number(fake()->unique()->numberBetween(1, 999999)),
            'patient_id'         => Patient::factory(),
            'medecin_id'         => Medecin::factory(),
            'subtotal'           => $subtotal,
            'discount'           => $discount,
            'insurance_coverage' => $insurance,
            'total'              => $total,
            'amount_paid'        => 0,
            'amount_due'         => $total,
            'currency'           => 'XAF',
            'status'             => fake()->randomElement(['draft', 'sent', 'paid']),
        ];
    }
}
