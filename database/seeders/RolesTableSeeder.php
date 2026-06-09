<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'Admin IT',
            'Petugas Loket',
            'Dokter',
            'Perawat',
            'Analis Lab',
            'Radiografer',
            'Apoteker',
            'Kasir / Keuangan',
            'Petugas Rekam Medis',
            'Direktur / Eksekutif',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }
    }
}