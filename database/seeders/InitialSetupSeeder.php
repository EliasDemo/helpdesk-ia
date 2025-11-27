<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialSetupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Crear institución de prueba
        $institution = Institution::firstOrCreate(
            ['slug' => 'institucion-demo'],
            [
                'name' => 'Institución Demo',
                'logo_path' => null,
            ]
        );

        // 2. Crear usuario admin si no existe
        $adminEmail = 'admin@demo.com';

        $user = User::firstOrCreate(
            ['email' => $adminEmail],
            [
                'name'           => 'Admin Demo',
                'password'       => Hash::make('password123'), // luego lo cambias
                'institution_id' => $institution->id,
                'role'           => 'super_admin',
            ]
        );
    }
}
