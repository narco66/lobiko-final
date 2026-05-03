<?php

namespace Database\Factories;

use App\Models\Structure;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StructureFactory extends Factory
{
    protected $model = Structure::class;

    public function definition(): array
    {
        $types = ['clinique', 'hopital', 'cabinet', 'pharmacie', 'laboratoire'];
        $type  = fake()->randomElement($types);

        return [
            'uuid'                => fake()->uuid(),
            'user_id'             => User::factory(),
            'name'                => ucfirst($type) . ' ' . fake()->company(),
            'type'                => $type,
            'registration_number' => strtoupper(fake()->bothify('##??####')),
            'phone'               => '+242' . fake()->numerify('#########'),
            'email'               => fake()->companyEmail(),
            'city'                => fake()->randomElement(['Brazzaville', 'Pointe-Noire', 'Dolisie']),
            'address'             => fake()->streetAddress(),
            'description'         => fake()->sentence(),
            'status'              => 'approved',
            'approved_at'         => now(),
        ];
    }
}
