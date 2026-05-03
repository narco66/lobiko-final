<?php

namespace Database\Factories;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    protected $model = Patient::class;

    public function definition(): array
    {
        return [
            'uuid'            => fake()->uuid(),
            'user_id'         => User::factory(),
            'first_name'      => fake()->firstName(),
            'last_name'       => fake()->lastName(),
            'birth_date'      => fake()->dateTimeBetween('-70 years', '-18 years')->format('Y-m-d'),
            'gender'          => fake()->randomElement(['M', 'F']),
            'phone'           => '+242' . fake()->numerify('#########'),
            'blood_group'     => fake()->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            'allergies'       => fake()->boolean(20) ? [fake()->word()] : null,
            'city'            => fake()->randomElement(['Brazzaville', 'Pointe-Noire', 'Dolisie', 'Nkayi']),
            'address'         => fake()->address(),
            'emergency_name'  => fake()->name(),
            'emergency_phone' => '+242' . fake()->numerify('#########'),
            'status'          => 'active',
        ];
    }
}
