<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <style>
        /* Reset & Base */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
        
        /* Header */
        header { background: #28a745; color: white; padding: 15px; text-align: center; }
        header h1 { font-size: 18px; }
        
        /* Navigation */
        nav { background: #333; padding: 10px; overflow-x: auto; white-space: nowrap; text-align: center; }
        nav a { color: white; text-decoration: none; margin: 5px 10px; font-size: 14px; }
        
        /* Container */
        .container { padding: 15px; max-width: 1400px; margin: 0 auto; background: white; }
        
        /* Table Responsive */
        .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table { width: 100%; min-width: 800px; border-collapse: collapse; margin: 15px 0; font-size: 11px; }
        th, td { border: 1px solid #ddd; padding: 6px 4px; text-align: center; white-space: nowrap; }
        th { background: #28a745; color: white; font-size: 10px; }
        tr:nth-child(even) { background: #f9f9f9; }
        
        /* Skor & Rank */
        .skor { background: #ffd700; font-weight: bold; }
        .rank-1 { background: #ffd700 !important; }
        .rank-2 { background: #c0c0c0 !important; }
        .rank-3 { background: #cd7f32 !important; }
        
        /* Formula Box */
        .formula-box { background: #f8f9fa; padding: 12px; margin-bottom: 15px; border-left: 4px solid #28a745; font-size: 12px; }
        
        /* Card */
        .card { background: white; border-radius: 8px; padding: 15px; margin-bottom: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        
        /* Button */
        .btn { display: inline-block; padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; font-size: 14px; }
        
        /* ====== RESPONSIVE ====== */
        @media (min-width: 768px) {
            header h1 { font-size: 24px; }
            nav a { margin: 0 15px; font-size: 16px; }
            .container { padding: 20px; }
            table { font-size: 12px; }
            th, td { padding: 10px 8px; }
            .formula-box { padding: 15px; font-size: 14px; }
        }
        
        /* Mobile: Small text, horizontal scroll for table */
        @media (max-width: 480px) {
            header h1 { font-size: 16px; }
            nav a { margin: 5px 8px; font-size: 12px; }
            .container { padding: 10px; }
            table { font-size: 10px; }
            th, td { padding: 4px 2px; }
            .formula-box { font-size: 11px; padding: 10px; }
        }
    </style>
</head>
<body>
    <header>
        <h1>Sistem Pemilihan Apotek Terbaik</h1>
    </header>
    <nav>
        <a href="/">🏠 Beranda</a>
        <a href="/data">📊 Data</a>
        <a href="/saw">🔢 SAW</a>
        <a href="/topsis">⚖️ TOPSIS</a>
        <a href="/ahp">📈 AHP</a>
    </nav>
    
    <div class="container">
        <h2>📊 Hasil Metode <?php echo $method; ?></h2>
        
        <!-- Rumus -->
        <div class="formula-box">
            <?php if($method == 'SAW'): ?>
                <strong>📐 Rumus SAW:</strong> V_i = Σ(w_j × r_ij)
            <?php elseif($method == 'TOPSIS'): ?>
                <strong>📐 Rumus TOPSIS:</strong> V_i = D⁻ / (D⁺ + D⁻)
            <?php elseif($method == 'AHP'): ?>
                <strong>📐 Rumus AHP:</strong> V_i = Σ(PV_j × n_ij)
            <?php endif; ?>
        </div>

        <!-- Table Responsive -->
        <div class="table-responsive">
            <table>
                <tr>
                    <th>Alt</th>
                    <th>Nama Apotek</th>
                    <th>Alamat</th>
                    <th>K1 (x)</th><th>K1 (r)</th>
                    <th>K2 (x)</th><th>K2 (r)</th>
                    <th>K3 (x)</th><th>K3 (r)</th>
                    <th>K4 (x)</th><th>K4 (r)</th>
                    <th>Skor</th>
                    <th>Rank</th>
                </tr>
                
                <?php foreach($results as $r): ?>
                <?php 
                $rankClass = '';
                if($r['rank'] == 1) $rankClass = 'rank-1';
                elseif($r['rank'] == 2) $rankClass = 'rank-2';
                elseif($r['rank'] == 3) $rankClass = 'rank-3';
                ?>
                <tr class="<?php echo $rankClass; ?>">
                    <td><strong><?php echo $r['alt']; ?></strong></td>
                    <td style="text-align:left;"><?php echo $r['name']; ?></td>
                    <td><?php echo $r['alamat']; ?></td>
                    
                    <?php foreach($r['detail'] as $d): ?>
                        <td><?php echo $d['nilai_awal'] ?? $d['normalisasi_terbobot'] ?? $d['priority_vector'] ?? ''; ?></td>
                        <td><?php echo $d['normalisasi'] ?? ''; ?></td>
                    <?php endforeach; ?>
                    
                    <td class="skor"><strong><?php echo number_format($r['skor'], 4); ?></strong></td>
                    <td><strong>#<?php echo $r['rank']; ?></strong></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <!-- Keterangan -->
        <div class="formula-box">
            <strong>📋 Keterangan:</strong><br>
            - K1: Kualitas Obat (Benefit, w=0.4) | K2: Ketersediaan (Benefit, w=0.3)<br>
            - K3: Harga Terjangkau (Cost, w=0.2) | K4: Jarak (Cost, w=0.1)
        </div>
    </div>
</body>
</html>