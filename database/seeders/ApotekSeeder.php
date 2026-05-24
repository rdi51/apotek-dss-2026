<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApotekSeeder extends Seeder
{
    public function run()
    {
        // Hapus data lama
        DB::table('pharmacy_criteria')->delete();
        DB::table('apothekes')->delete();
        
        // Data Apotek
        $apoteks = [
            ['name' => 'Kimia Farma', 'alamat' => 'Jakarta'],
            ['name' => 'Apotek K24', 'alamat' => 'Surabaya'],
            ['name' => 'Guardian', 'alamat' => 'Bandung'],
            ['name' => 'Century', 'alamat' => 'Medan'],
            ['name' => 'Watjek', 'alamat' => 'Jakarta'],
            ['name' => 'Apotek Promo', 'alamat' => 'Semarang'],
            ['name' => 'Indomaret pharma', 'alamat' => 'Tangerang'],
            ['name' => 'Alfa medial', 'alamat' => 'Depok'],
            ['name' => 'Mandiri farma', 'alamat' => 'Yogyakarta'],
            ['name' => 'Apotek Nurani', 'alamat' => 'Bekasi'],
        ];

        foreach ($apoteks as $apotek) {
            DB::table('apothekes')->insert($apotek);
        }

        // Data Nilai [K1, K2, K3, K4]
        $nilai = [
            [0.85, 0.90, 0.75, 0.80],  // A1
            [0.80, 0.85, 0.70, 0.75], // A2
            [0.75, 0.80, 0.65, 0.70], // A3
            [0.70, 0.75, 0.60, 0.65], // A4
            [0.65, 0.70, 0.80, 0.70], // A5
            [0.60, 0.65, 0.85, 0.60], // A6
            [0.55, 0.60, 0.90, 0.55], // A7
            [0.50, 0.55, 0.95, 0.50], // A8
            [0.45, 0.50, 0.55, 0.45], // A9
            [0.40, 0.45, 0.50, 0.40], // A10
        ];

        $apotekId = 1;
        foreach ($nilai as $data) {
            for ($kriteriaId = 1; $kriteriaId <= 4; $kriteriaId++) {
                DB::table('pharmacy_criteria')->insert([
                    'apotek_id' => $apotekId,
                    'criteria_id' => $kriteriaId,
                    'nilai' => $data[$kriteriaId - 1],
                ]);
            }
            $apotekId++;
        }
    }
}