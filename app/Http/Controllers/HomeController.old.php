<?php

namespace App\Http\Controllers;

use App\Models\Apotek;
use App\Models\Criteria;
use App\Services\DssCalculator;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $title = "Sistem Pendukung Keputusan Pemilihan Apotek";
        return view('home', compact('title'));
    }

    public function saw()
    {
        $calculator = new DssCalculator();
        $results = $calculator->calculateSaw();
        
        $title = "Metode SAW - Hasil Ranking";
        return view('result', compact('title', 'results'));
    }

    public function topsis()
    {
        $calculator = new DssCalculator();
        $results = $calculator->calculateTopsis();
        
        $title = "Metode TOPSIS - Hasil Ranking";
        return view('result', compact('title', 'results'));
    }

    public function ahp()
    {
        $calculator = new DssCalculator();
        $results = $calculator->calculateAHP();
        
        $title = "Metode AHP - Hasil Ranking";
        return view('result', compact('title', 'results'));
    }
    
    public function data()
    {
        $apothekes = Apotek::with('criteriaRatings')->get();
        $criterias = Criteria::all();
        
        $title = "Data Nilai Apotek";
        return view('data', compact('title', 'apothekes', 'criterias'));
    }
}