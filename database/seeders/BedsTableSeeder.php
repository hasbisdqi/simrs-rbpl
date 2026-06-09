<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bed;

class BedsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $beds = [
            [
                'ward_name' => 'ICU',
                'class' => 'VIP',
                'bed_number' => 'ICU-01',
                'status' => 'Vacant',
            ],
            [
                'ward_name' => 'ICU',
                'class' => 'VIP',
                'bed_number' => 'ICU-02',
                'status' => 'Occupied',
            ],
            [
                'ward_name' => 'Poli Umum',
                'class' => 'Kelas 3',
                'bed_number' => 'PU-01',
                'status' => 'Vacant',
            ],
            [
                'ward_name' => 'Rawat Inap 1',
                'class' => 'Kelas 1',
                'bed_number' => 'RI-01',
                'status' => 'Vacant',
            ],
            [
                'ward_name' => 'Rawat Inap 2',
                'class' => 'Kelas 2',
                'bed_number' => 'RI-02',
                'status' => 'Under-cleaning',
            ],
        ];

        foreach ($beds as $bed) {
            Bed::firstOrCreate(
                ['bed_number' => $bed['bed_number']],
                $bed
            );
        }
    }
}