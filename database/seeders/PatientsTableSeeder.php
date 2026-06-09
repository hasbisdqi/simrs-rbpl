<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Patient;

class PatientsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patients = [
            [
                'no_rm' => 'RS-2026-06-000001',
                'nik' => '3201234567890001',
                'name' => 'Budi Santoso',
                'birth_date' => '1985-07-15',
                'gender' => 'Laki-laki',
                'address_details' => 'Jl. Merdeka No. 12, Jakarta',
                'allergies' => 'Tidak ada',
            ],
            [
                'no_rm' => 'RS-2026-06-000002',
                'nik' => '3201234567890002',
                'name' => 'Siti Aminah',
                'birth_date' => '1990-11-02',
                'gender' => 'Perempuan',
                'address_details' => 'Jl. Sudirman No. 45, Bandung',
                'allergies' => 'Seafood',
            ],
            [
                'no_rm' => 'RS-2026-06-000003',
                'nik' => '3201234567890003',
                'name' => 'Rahmat Hidayat',
                'birth_date' => '1978-03-24',
                'gender' => 'Laki-laki',
                'address_details' => 'Jl. Diponegoro No. 9, Surabaya',
                'allergies' => 'Lateks',
            ],
            [
                'no_rm' => 'RS-2026-06-000004',
                'nik' => '3201234567890004',
                'name' => 'Dewi Kusuma',
                'birth_date' => '2000-12-05',
                'gender' => 'Perempuan',
                'address_details' => 'Jl. Ahmad Yani No. 78, Semarang',
                'allergies' => 'Penisilin',
            ],
            [
                'no_rm' => 'RS-2026-06-000005',
                'nik' => '3201234567890005',
                'name' => 'Andi Wijaya',
                'birth_date' => '1965-06-18',
                'gender' => 'Laki-laki',
                'address_details' => 'Jl. Gajah Mada No. 32, Yogyakarta',
                'allergies' => 'Asam mefenamat',
            ],
        ];

        foreach ($patients as $patient) {
            Patient::firstOrCreate(
                ['no_rm' => $patient['no_rm']],
                $patient
            );
        }
    }
}