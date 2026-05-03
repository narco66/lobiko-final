<?php

namespace Database\Factories;

use App\Models\Medecin;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MedecinFactory extends Factory
{
    protected $model = Medecin::class;

    public function definition(): array
    {
        $specialties = [
            'Médecine générale', 'Cardiologie', 'Pédiatrie', 'Gynécologie',
            'Dermatologie', 'Ophtalmologie', 'Neurologie', 'Chirurgie générale',
        ];

        return [
            'uuid'                 => fake()->uuid(),
            'user_id'              => User::factory(),
            'structure_id'         => null,
            'first_name'           => fake()->firstName('male'),
            'last_name'            => fake()->lastName(),
            'specialty'            => fake()->randomElement($specialties),
            'license_number'       => 'MED-' . fake()->numerify('#####'),
            'phone'                => '+242' . fake()->numerify('#########'),
            'city'                 => fake()->randomElement(['Brazzaville', 'Pointe-Noire', 'Dolisie']),
            'address'              => fake()->streetAddress(),
            'bio'                  => fake()->paragraph(),
            'consultation_fee'     => fake()->randomElement([5000, 10000, 15000, 20000, 25000]),
            'teleconsultation_fee' => fake()->randomElement([3000, 5000, 8000, 10000]),
            'status'               => 'approved',
            'is_available'         => true,
            'approved_at'          => now(),
        ];
    }
}
