<?php

namespace App\Http\Controllers;

use App\Models\Apotek;
use App\Models\Criteria;
use App\Models\PharmacyCriteria;
use App\Services\DssCalculator;
use Illuminate\Http\Request;

class ApotekController extends Controller
{
    // Halaman Utama
    public function index()
    {
        $title = "Sistem Pendukung Keputusan Pemilihan Apotek";
        return view('home', compact('title'));
    }

    //Hasil SAW
    public function saw()
    {
        $calculator = new DssCalculator();
        $results = $calculator->calculateSaw();
        $title = "Metode SAW - Hasil Ranking";
        return view('result', compact('title', 'results'));
    }

    // Hasil TOPSIS
    public function topsis()
    {
        $calculator = new DssCalculator();
        $results = $calculator->calculateTopsis();
        $title = "Metode TOPSIS - Hasil Ranking";
        return view('result', compact('title', 'results'));
    }

    // Hasil AHP
    public function ahp()
    {
        $calculator = new DssCalculator();
        $results = $calculator->calculateAHP();
        $title = "Metode AHP - Hasil Ranking";
        return view('result', compact('title', 'results'));
    }

    // Lihat Data
    public function data()
    {
        $apothekes = Apotek::with('criteriaRatings')->get();
        $criterias = Criteria::all();
        $title = "Data Nilai Apotek";
        return view('data', compact('title', 'apothekes', 'criterias'));
    }

    // Form Tambah Apotek
    public function create()
    {
        $title = "Tambah Apotek Baru";
        $criterias = Criteria::all();
        return view('create', compact('title', 'criterias'));
    }

    // Simpan Apotek Baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required',
            'alamat' => 'required',
            'nilai.*' => 'required|numeric|min:0|max:1',
        ]);

        // Simpan apotek
        $apotek = Apotek::create([
            'name' => $request->name,
            'alamat' => $request->alamat,
        ]);

        // Simpan nilai kriteria
        $criterias = Criteria::all();
        foreach ($criterias as $key => $criteria) {
            PharmacyCriteria::create([
                'apotek_id' => $apotek->id,
                'criteria_id' => $criteria->id,
                'nilai' => $request->nilai[$key],
            ]);
        }

        return redirect('/data')->with('success', 'Apotek berhasil ditambahkan!');
    }

    // Edit Apotek
    public function edit($id)
    {
        $apotek = Apotek::with('criteriaRatings')->findOrFail($id);
        $criterias = Criteria::all();
        $title = "Edit Apotek: " . $apotek->name;
        return view('edit', compact('title', 'apotek', 'criterias'));
    }

    // Update Apotek
    public function update(Request $request, $id)
    {
        $apotek = Apotek::findOrFail($id);
        $apotek->update([
            'name' => $request->name,
            'alamat' => $request->alamat,
        ]);

        // Update nilai kriteria
        foreach ($apotek->criteriaRatings as $key => $rating) {
            PharmacyCriteria::where('id', $rating->id)->update([
                'nilai' => $request->nilai[$key],
            ]);
        }

        return redirect('/data')->with('success', 'Apotek berhasil diupdate!');
    }

    // Hapus Apotek
    public function delete($id)
    {
        $apotek = Apotek::findOrFail($id);
        PharmacyCriteria::where('apotek_id', $id)->delete();
        $apotek->delete();

        return redirect('/data')->with('success', 'Apotek berhasil dihapus!');
    }
}