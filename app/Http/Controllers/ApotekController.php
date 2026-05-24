<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Apotek;
use App\Models\Criteria;
use App\Models\PharmacyCriteria;
use App\Services\DssCalculator;

class ApotekController extends Controller
{
    // ====== HALAMAN UTAMA ======
    public function index()
    {
        $title = "Sistem Pendukung Keputusan Pemilihan Apotek";
        return view('home', compact('title'));
    }

    // ====== DATA ======
    public function data()
    {
        $apothekes = Apotek::with('criteriaRatings')->get();
        $criterias = Criteria::all();
        $title = "Data Nilai Apotek";
        return view('data', compact('title', 'apothekes', 'criterias'));
    }

    // ====== METODE DSS ======
    public function saw()
    {
        $calculator = new DssCalculator();
        $results = $calculator->calculateSaw();
        $title = "Metode SAW";
        $method = "SAW";
        return view('result', compact('title', 'results', 'method'));
    }

    public function topsis()
    {
        $calculator = new DssCalculator();
        $results = $calculator->calculateTopsis();
        $title = "Metode TOPSIS";
        $method = "TOPSIS";
        return view('result', compact('title', 'results', 'method'));
    }

    public function ahp()
    {
        $calculator = new DssCalculator();
        $results = $calculator->calculateAHP();
        $title = "Metode AHP";
        $method = "AHP";
        return view('result', compact('title', 'results', 'method'));
    }

    // ====== CREATE - Form Tambah ======
    public function create()
    {
        $title = "Tambah Apotek Baru";
        $criterias = Criteria::all();
        return view('create', compact('title', 'criterias'));
    }

    // ====== STORE - Simpan Data Baru ======
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'alamat' => 'required',
            'nilai' => 'required|array',
            'nilai.*' => 'required|numeric|min:0|max:1',
        ]);

        // Simpan apotek
        $apotek = Apotek::create([
            'name' => $request->name,
            'alamat' => $request->alamat,
        ]);

        // Simpan nilai kriteria
        foreach ($request->nilai as $criteriaId => $nilai) {
            PharmacyCriteria::create([
                'apotek_id' => $apotek->id,
                'criteria_id' => $criteriaId + 1,
                'nilai' => $nilai,
            ]);
        }

        return redirect('/data')->with('success', 'Apotek berhasil ditambahkan!');
    }

    // ====== EDIT - Form Edit ======
    public function edit($id)
    {
        $apotek = Apotek::with('criteriaRatings')->findOrFail($id);
        $criterias = Criteria::all();
        $title = "Edit Apotek: " . $apotek->name;
        return view('edit', compact('title', 'apotek', 'criterias'));
    }

    // ====== UPDATE - Simpan Edit ======
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'alamat' => 'required',
            'nilai' => 'required|array',
            'nilai.*' => 'required|numeric|min:0|max:1',
        ]);

        $apotek = Apotek::findOrFail($id);
        $apotek->update([
            'name' => $request->name,
            'alamat' => $request->alamat,
        ]);

        // Update nilai kriteria
        foreach ($apotek->criteriaRatings as $i => $rating) {
            PharmacyCriteria::where('id', $rating->id)->update([
                'nilai' => $request->nilai[$i],
            ]);
        }

        return redirect('/data')->with('success', 'Apotek berhasil diupdate!');
    }

    // ====== DELETE - Hapus ======
    public function delete($id)
    {
        $apotek = Apotek::findOrFail($id);
        PharmacyCriteria::where('apotek_id', $id)->delete();
        $apotek->delete();

        return redirect('/data')->with('success', 'Apotek berhasil dihapus!');
    }
}