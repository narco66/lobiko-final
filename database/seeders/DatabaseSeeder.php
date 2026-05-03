<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            Phase3Seeder::class,
        ]);

        $this->command->info('');
        $this->command->info('✅ Base de données LOBIKO initialisée avec succès!');
        $this->command->info('');
        $this->command->info('Comptes de démonstration:');
        $this->command->table(
            ['Rôle', 'Email', 'Mot de passe'],
            [
                ['Super Admin',   'superadmin@lobiko.cg', 'SuperAdmin@2024!'],
                ['Admin Système', 'admin@lobiko.cg',      'Admin@2024!'],
                ['Finance',       'finance@lobiko.cg',    'Finance@2024!'],
                ['Patient',       'patient@lobiko.cg',    'Patient@2024!'],
                ['Médecin',       'medecin@lobiko.cg',    'Medecin@2024!'],
                ['Structure',     'structure@lobiko.cg',  'Structure@2024!'],
                ['Laboratoire',   'labo@lobiko.cg',       'Labo@2024!'],
                ['Pharmacie',     'pharmacie@lobiko.cg',  'Pharmacie@2024!'],
                ['Assurance',     'assurance@lobiko.cg',  'Assurance@2024!'],
                ['Agent agréé',   'agent@lobiko.cg',      'Agent@2024!'],
                ['Support',       'support@lobiko.cg',    'Support@2024!'],
                ['Régulateur',    'regulateur@lobiko.cg', 'Regulateur@2024!'],
            ]
        );
    }
}
