<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = DB::table('users')->where('email', 'admin@barangay.gov.ph')->first();
        if (!$admin) {
            DB::table('users')->insert([
                'name' => 'Maria Santos',
                'email' => 'admin@barangay.gov.ph',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '09171234567',
                'address_details' => json_encode([
                    'purok' => 'Purok 1',
                    'barangay' => 'San Isidro',
                    'municipality' => 'Manila',
                    'province' => 'Metro Manila',
                ]),
                'birthdate' => '1985-03-15',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $residents = [
            ['Juan Dela Cruz', 'juan@example.com', '09181234567', 'Purok 2', 'San Isidro', 'Manila', 'Metro Manila', '1990-07-22'],
            ['Maria Reyes', 'maria@example.com', '09191234568', 'Purok 1', 'San Isidro', 'Manila', 'Metro Manila', '1995-11-08'],
            ['Pedro Santos', 'pedro@example.com', '09201234569', 'Purok 3', 'San Isidro', 'Manila', 'Metro Manila', '1988-04-17'],
            ['Ana Gonzales', 'ana@example.com', '09211234570', 'Purok 2', 'San Isidro', 'Manila', 'Metro Manila', '2000-09-30'],
            ['Jose Garcia', 'jose@example.com', '09221234571', 'Purok 1', 'San Isidro', 'Manila', 'Metro Manila', '1975-12-05'],
        ];

        foreach ($residents as $r) {
            $existing = DB::table('users')->where('email', $r[1])->first();
            if ($existing) continue;

            DB::table('users')->insert([
                'name' => $r[0],
                'email' => $r[1],
                'password' => Hash::make('password'),
                'role' => 'resident',
                'phone' => $r[2],
                'address_details' => json_encode([
                    'purok' => $r[3],
                    'barangay' => $r[4],
                    'municipality' => $r[5],
                    'province' => $r[6],
                ]),
                'birthdate' => $r[7],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
