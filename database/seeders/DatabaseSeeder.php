<?php

namespace Database\Seeders;

use App\Models\Apotek;
use App\Models\Criteria;
use App\Models\PharmacyCriteria;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Kriteria
        $c1 = Criteria::create(['nama_kriteria' => 'Kualitas Obat', 'bobot' => 0.4, 'jenis' => 'benefit']);
        $c2 = Criteria::create(['nama_kriteria' => 'Ketersediaan Obat', 'bobot' => 0.3, 'jenis' => 'benefit']);
        $c3 = Criteria::create(['nama_kriteria' => 'Harga Terjangkau', 'bobot' => 0.2, 'jenis' => 'cost']);
        $c4 = Criteria::create(['nama_kriteria' => 'Jarak Lokas', 'bobot' => 0.1, 'jenis' => 'cost']);

        // 2. Buat 10 Apotek Indonesia
        $apotekData = [
            ['name' => 'Kimia Farma', 'alamat' => 'Jakarta'],
            ['name' => 'Apotek Kimia Farma', 'alamat' => 'Bandung'],
            ['name' => 'Apotek Century', 'alamat' => 'Surabaya'],
            ['name' => 'Apotek K24', 'alamat' => 'Semarang'],
            ['name' => 'Apotek Halo Farma', 'alamat' => 'Medan'],
            ['name' => 'Apotek Satria', 'alamat' => 'Makassar'],
            ['name' => 'Apotek Pharma', 'alamat' => 'Yogyakarta'],
            ['name' => 'Apotek Indomeds', 'alamat' => 'Denpasar'],
            ['name' => 'Apotek Mutiara', 'alamat' => 'Padang'],
            ['name' => 'Apotek Berkah', 'alamat' => 'Jakarta Selatan'],
        ];

        // Data nilai contoh (udah dinormalisasi)
        $nilaiData = [
            [0.974, 0.947, 0.889, 0.944], // Kimia Farma
            [0.923, 1.000, 0.944, 0.889], // Apotek Kimia Farma
            [1.000, 0.926, 0.833, 1.000], // Century
            [0.949, 0.968, 1.000, 0.978], // K24
            [0.912, 0.935, 0.912, 0.923], // Halo Farma
            [0.890, 0.912, 0.945, 0.890], // Satria
            [0.956, 0.923, 0.878, 0.956], // Pharma
            [0.934, 0.945, 0.923, 0.934], // Indomeds
            [0.867, 0.890, 0.978, 0.867], // Mutiara
            [0.901, 0.912, 0.956, 0.901], // Berkah
        ];

        foreach ($apotekData as $index => $data) {
            $apotek = Apotek::create([
                'name' => $data['name'],
                'alamat' => $data['alamat']
            ]);
            
            PharmacyCriteria::create(['apotek_id' => $apotek->id, 'criteria_id' => $c1->id, 'nilai' => $nilaiData[$index][0]]);
            PharmacyCriteria::create(['apotek_id' => $apotek->id, 'criteria_id' => $c2->id, 'nilai' => $nilaiData[$index][1]]);
            PharmacyCriteria::create(['apotek_id' => $apotek->id, 'criteria_id' => $c3->id, 'nilai' => $nilaiData[$index][2]]);
            PharmacyCriteria::create(['apotek_id' => $apotek->id, 'criteria_id' => $c4->id, 'nilai' => $nilaiData[$index][3]]);
        }

        echo "Data 10 Apotek Indonesia berhasil diinsert!";
    }
}