<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'type' => 'Obat',
                'code' => 'OBT-001',
                'name' => 'Paracetamol 500mg',
                'stock' => 150,
                'min_stock' => 20,
                'price' => 1200.00,
                'expired_date' => '2027-12-31',
            ],
            [
                'type' => 'Obat',
                'code' => 'OBT-002',
                'name' => 'Amoxicillin 500mg',
                'stock' => 90,
                'min_stock' => 15,
                'price' => 4500.00,
                'expired_date' => '2027-09-15',
            ],
            [
                'type' => 'Lab',
                'code' => 'LAB-001',
                'name' => 'Hematologi Lengkap',
                'stock' => 0,
                'min_stock' => 0,
                'price' => 75000.00,
                'expired_date' => null,
            ],
            [
                'type' => 'Rad',
                'code' => 'RAD-001',
                'name' => 'CT Scan Kepala',
                'stock' => 0,
                'min_stock' => 0,
                'price' => 450000.00,
                'expired_date' => null,
            ],
            [
                'type' => 'Tindakan',
                'code' => 'TDK-001',
                'name' => 'Visite Dokter',
                'stock' => 0,
                'min_stock' => 0,
                'price' => 25000.00,
                'expired_date' => null,
            ],
            [
                'type' => 'ATK',
                'code' => 'ATK-001',
                'name' => 'Sarung Tangan Steril',
                'stock' => 500,
                'min_stock' => 50,
                'price' => 1500.00,
                'expired_date' => '2028-06-30',
            ],
        ];

        foreach ($items as $item) {
            Item::firstOrCreate(
                ['code' => $item['code']],
                $item
            );
        }
    }
}