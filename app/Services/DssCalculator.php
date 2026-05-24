<?php

namespace App\Services;

use App\Models\Apotek;
use App\Models\Criteria;
use App\Models\PharmacyCriteria;

class DssCalculator
{
    protected $apoteks;
    protected $criterias;
    protected $matrix;

    public function __construct()
    {
        $this->loadData();
    }

    protected function loadData()
    {
        $this->apoteks = Apotek::orderBy('id')->get();
        $this->criterias = Criteria::orderBy('id')->get();
        
        $this->matrix = [];
        foreach ($this->apoteks as $key => $apotek) {
            $ratings = PharmacyCriteria::where('apotek_id', $apotek->id)
                ->orderBy('criteria_id')
                ->pluck('nilai')
                ->toArray();
            $this->matrix[$apotek->id] = $ratings;
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // METODE SAW
    // ═══════════════════════════════════════════════════════════════
    public function calculateSaw()
    {
        $results = [];
        
        foreach ($this->apoteks as $apotek) {
            $rumusDetail = [];
            $totalSkor = 0;
            $alt = 'A' . $apotek->id;  // A1, A2, A3... sesuai ID
            
            foreach ($this->criterias as $j => $criteria) {
                $nilai = $this->matrix[$apotek->id][$j] ?? 0;
                $bobot = $criteria->bobot;
                
                $col = array_column($this->matrix, $j);
                $max = max($col);
                $min = min($col);
                
                if ($criteria->jenis == 'benefit') {
                    $nilaiNormalisasi = $max != 0 ? $nilai / $max : 0;
                } else {
                    $nilaiNormalisasi = $nilai != 0 ? $min / $nilai : 0;
                }
                
                $skorTambah = $nilaiNormalisasi * $bobot;
                $totalSkor += $skorTambah;
                
                $rumusDetail[] = [
                    'kriteria' => $criteria->nama_kriteria,
                    'bobot' => $bobot,
                    'jenis' => $criteria->jenis,
                    'nilai_awal' => $nilai,
                    'max_min' => $criteria->jenis == 'benefit' ? $max : $min,
                    'normalisasi' => number_format($nilaiNormalisasi, 4),
                    'hasil' => number_format($skorTambah, 4)
                ];
            }
            
            $results[] = [
                'alt' => $alt,
                'id' => $apotek->id,
                'name' => $apotek->name,
                'alamat' => $apotek->alamat,
                'detail' => $rumusDetail,
                'skor' => $totalSkor,
                'rank' => 0
            ];
        }

        // Urutkan berdasarkan skor DESC, lalu simpan ranking
        usort($results, function($a, $b) {
            return $b['skor'] <=> $a['skor'];
        });

        foreach ($results as $i => $r) {
            $results[$i]['rank'] = $i + 1;
        }

        return $results;
    }

    // ═══════════════════════════════════════════════════════════════
    // METODE TOPSIS
    // ═══════════════════════════════════════════════════════════════
    public function calculateTopsis()
    {
        $sumSquares = array_fill(0, $this->criterias->count(), 0);
        
        foreach ($this->matrix as $values) {
            foreach ($values as $i => $val) {
                $sumSquares[$i] += pow($val, 2);
            }
        }

        $denominator = array_map('sqrt', $sumSquares);

        $normalisasi = [];
        foreach ($this->matrix as $apotekId => $values) {
            foreach ($values as $i => $val) {
                $norm = $denominator[$i] != 0 ? $val / $denominator[$i] : 0;
                $normalisasi[$apotekId][$i] = $norm;
            }
        }

        $terbobot = [];
        foreach ($normalisasi as $apotekId => $values) {
            foreach ($values as $i => $val) {
                $terbobot[$apotekId][$i] = $val * $this->criterias[$i]->bobot;
            }
        }

        $idealPos = [];
        $idealNeg = [];
        foreach ($this->criterias as $i => $criteria) {
            $col = array_column($terbobot, $i);
            if ($criteria->jenis == 'benefit') {
                $idealPos[$i] = max($col);
                $idealNeg[$i] = min($col);
            } else {
                $idealPos[$i] = min($col);
                $idealNeg[$i] = max($col);
            }
        }

        $results = [];
        
        foreach ($this->apoteks as $apotek) {
            $dPlus = 0;
            $dMinus = 0;
            $detailHitung = [];
            $alt = 'A' . $apotek->id;
            
            foreach ($this->criterias as $i => $criteria) {
                $val = $terbobot[$apotek->id][$i] ?? 0;
                $norm = $normalisasi[$apotek->id][$i] ?? 0;
                $distPlus = pow($idealPos[$i] - $val, 2);
                $distMinus = pow($val - $idealNeg[$i], 2);
                
                $dPlus += $distPlus;
                $dMinus += $distMinus;
                
                $detailHitung[] = [
                    'kriteria' => $criteria->nama_kriteria,
                    'normalisasi' => number_format($norm, 4),
                    'normalisasi_terbobot' => number_format($val, 4),
                    'd_plus_kuadrat' => number_format($distPlus, 4),
                    'd_minus_kuadrat' => number_format($distMinus, 4)
                ];
            }
            
            $dPlus = sqrt($dPlus);
            $dMinus = sqrt($dMinus);
            $skor = ($dPlus + $dMinus) != 0 ? $dMinus / ($dPlus + $dMinus) : 0;
            
            $results[] = [
                'alt' => $alt,
                'id' => $apotek->id,
                'name' => $apotek->name,
                'alamat' => $apotek->alamat,
                'd_plus' => number_format($dPlus, 4),
                'd_minus' => number_format($dMinus, 4),
                'detail' => $detailHitung,
                'skor' => $skor,
                'rank' => 0
            ];
        }

        usort($results, function($a, $b) {
            return $b['skor'] <=> $a['skor'];
        });

        foreach ($results as $i => $r) {
            $results[$i]['rank'] = $i + 1;
        }

        return $results;
    }

    // ═══════════════════════════════════════════════════════════════
    // METODE AHP
    // ═══════════════════════════════════════════════════════════════
    public function calculateAHP()
    {
        $results = [];
        
        foreach ($this->apoteks as $apotek) {
            $rumusDetail = [];
            $totalSkor = 0;
            $alt = 'A' . $apotek->id;
            
            foreach ($this->criterias as $j => $criteria) {
                $nilai = $this->matrix[$apotek->id][$j] ?? 0;
                $b = $criteria->bobot;
                
                $col = array_column($this->matrix, $j);
                $max = max($col);
                $min = min($col);
                
                if ($criteria->jenis == 'benefit') {
                    $nilaiNormalisasi = $max != 0 ? $nilai / $max : 0;
                } else {
                    $nilaiNormalisasi = $nilai != 0 ? $min / $nilai : 0;
                }
                
                $skorTambah = $nilaiNormalisasi * $b;
                $totalSkor += $skorTambah;
                
                $rumusDetail[] = [
                    'kriteria' => $criteria->nama_kriteria,
                    'priority_vector' => $b,
                    'nilai_awal' => $nilai,
                    'nilai_normalisasi' => number_format($nilaiNormalisasi, 4),
                    'hasil' => number_format($skorTambah, 4)
                ];
            }
            
            $results[] = [
                'alt' => $alt,
                'id' => $apotek->id,
                'name' => $apotek->name,
                'alamat' => $apotek->alamat,
                'detail' => $rumusDetail,
                'skor' => $totalSkor,
                'rank' => 0
            ];
        }

        usort($results, function($a, $b) {
            return $b['skor'] <=> $a['skor'];
        });

        foreach ($results as $i => $r) {
            $results[$i]['rank'] = $i + 1;
        }

        return $results;
    }
}