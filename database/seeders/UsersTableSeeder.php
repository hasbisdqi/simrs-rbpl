<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin IT',
                'email' => 'admin@example.com',
                'role' => 'Admin IT',
                'unit' => 'IT',
            ],
            [
                'name' => 'Petugas Loket',
                'email' => 'loket@example.com',
                'role' => 'Petugas Loket',
                'unit' => 'Loket',
            ],
            [
                'name' => 'Dokter Poli',
                'email' => 'dokter@example.com',
                'role' => 'Dokter',
                'unit' => 'Poli',
            ],
            [
                'name' => 'Perawat IGD',
                'email' => 'perawat@example.com',
                'role' => 'Perawat',
                'unit' => 'IGD',
            ],
            [
                'name' => 'Analis Lab',
                'email' => 'lab@example.com',
                'role' => 'Analis Lab',
                'unit' => 'Lab',
            ],
            [
                'name' => 'Radiografer',
                'email' => 'rad@example.com',
                'role' => 'Radiografer',
                'unit' => 'Radiologi',
            ],
            [
                'name' => 'Apoteker',
                'email' => 'apoteker@example.com',
                'role' => 'Apoteker',
                'unit' => 'Farmasi',
            ],
            [
                'name' => 'Kasir',
                'email' => 'kasir@example.com',
                'role' => 'Kasir / Keuangan',
                'unit' => 'Keuangan',
            ],
            [
                'name' => 'Petugas Rekam Medis',
                'email' => 'rekammedis@example.com',
                'role' => 'Petugas Rekam Medis',
                'unit' => 'Rekam Medis',
            ],
            [
                'name' => 'Direktur',
                'email' => 'direktur@example.com',
                'role' => 'Direktur / Eksekutif',
                'unit' => 'Direksi',
            ],
        ];

        foreach ($users as $user) {
            $role = Role::where('name', $user['role'])->first();
            User::firstOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'role_id' => $role ? $role->id : null,
                    'unit' => $user['unit'],
                    'is_active' => true,
                ]
            );
        }
    }
}