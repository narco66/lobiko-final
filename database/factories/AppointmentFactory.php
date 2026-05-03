<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Medecin;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        $status = fake()->randomElement(['pending', 'confirmed', 'completed', 'cancelled']);

        return [
            'uuid'         => fake()->uuid(),
            'patient_id'   => Patient::factory(),
            'medecin_id'   => Medecin::factory(),
            'structure_id' => null,
            'time_slot_id' => null,
            'scheduled_at' => fake()->dateTimeBetween('-3 months', '+1 month'),
            'type'         => fake()->randomElement(['consultation', 'teleconsultation']),
            'status'       => $status,
            'notes'        => fake()->optional()->sentence(),
            'confirmed_at' => in_array($status, ['confirmed', 'completed']) ? now() : null,
            'cancelled_at' => $status === 'cancelled' ? now() : null,
        ];
    }
}
