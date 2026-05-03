<?php

namespace Database\Factories;

use App\Models\Medecin;
use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Database\Eloquent\Factories\Factory;

class PrescriptionFactory extends Factory
{
    protected $model = Prescription::class;

    public function definition(): array
    {
        return [
            'uuid'       => fake()->uuid(),
            'number'     => 'ORD-' . strtoupper(fake()->bothify('####??')),
            'patient_id' => Patient::factory(),
            'medecin_id' => Medecin::factory(),
            'status'     => fake()->randomElement(['active', 'dispensed', 'expired']),
            'notes'      => fake()->optional()->sentence(),
            'valid_until'=> fake()->dateTimeBetween('now', '+30 days')->format('Y-m-d'),
        ];
    }
}
