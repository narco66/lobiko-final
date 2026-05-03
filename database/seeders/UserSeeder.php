<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $users = [
            [
                'name'              => 'Super Administrateur',
                'email'             => 'superadmin@lobiko.cg',
                'password'          => Hash::make('SuperAdmin@2024!'),
                'email_verified_at' => now(),
                'role'              => 'super_admin',
            ],
            [
                'name'              => 'Admin Système',
                'email'             => 'admin@lobiko.cg',
                'password'          => Hash::make('Admin@2024!'),
                'email_verified_at' => now(),
                'role'              => 'admin_systeme',
            ],
            [
                'name'              => 'Admin Financier',
                'email'             => 'finance@lobiko.cg',
                'password'          => Hash::make('Finance@2024!'),
                'email_verified_at' => now(),
                'role'              => 'admin_financier',
            ],
            [
                'name'              => 'Jean-Baptiste Moukassa',
                'email'             => 'patient@lobiko.cg',
                'password'          => Hash::make('Patient@2024!'),
                'email_verified_at' => now(),
                'role'              => 'patient',
            ],
            [
                'name'              => 'Dr. Alphonse Nkounkou',
                'email'             => 'medecin@lobiko.cg',
                'password'          => Hash::make('Medecin@2024!'),
                'email_verified_at' => now(),
                'role'              => 'medecin',
            ],
            [
                'name'              => 'Clinique Sainte-Marie',
                'email'             => 'structure@lobiko.cg',
                'password'          => Hash::make('Structure@2024!'),
                'email_verified_at' => now(),
                'role'              => 'structure_medicale',
            ],
            [
                'name'              => 'Laboratoire BioMed Congo',
                'email'             => 'labo@lobiko.cg',
                'password'          => Hash::make('Labo@2024!'),
                'email_verified_at' => now(),
                'role'              => 'laboratoire',
            ],
            [
                'name'              => 'Pharmacie du Peuple',
                'email'             => 'pharmacie@lobiko.cg',
                'password'          => Hash::make('Pharmacie@2024!'),
                'email_verified_at' => now(),
                'role'              => 'pharmacie',
            ],
            [
                'name'              => 'CNAMGS',
                'email'             => 'assurance@lobiko.cg',
                'password'          => Hash::make('Assurance@2024!'),
                'email_verified_at' => now(),
                'role'              => 'assurance',
            ],
            [
                'name'              => 'Pierre Mboungou',
                'email'             => 'agent@lobiko.cg',
                'password'          => Hash::make('Agent@2024!'),
                'email_verified_at' => now(),
                'role'              => 'agent_agree',
            ],
            [
                'name'              => 'Support LOBIKO',
                'email'             => 'support@lobiko.cg',
                'password'          => Hash::make('Support@2024!'),
                'email_verified_at' => now(),
                'role'              => 'support_client',
            ],
            [
                'name'              => 'Ministère de la Santé',
                'email'             => 'regulateur@lobiko.cg',
                'password'          => Hash::make('Regulateur@2024!'),
                'email_verified_at' => now(),
                'role'              => 'regulateur_sante',
            ],
        ];

        foreach ($users as $userData) {
            $role = $userData['role'];
            unset($userData['role']);

            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );

            $user->syncRoles([$role]);

            $this->command->info("✓ Utilisateur [{$user->name}] créé avec le rôle [{$role}].");
        }
    }
}
