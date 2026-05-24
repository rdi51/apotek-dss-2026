<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f4f4f4; }
        header { background: #007bff; color: white; padding: 20px; text-align: center; }
        nav { background: #333; padding: 10px; text-align: center; }
        nav a { color: white; text-decoration: none; margin: 0 15px; }
        .container { width: 60%; margin: 20px auto; background: white; padding: 20px; border-radius: 5px; }
        table { width: 100%; }
        td { padding: 10px; }
        input { padding: 8px; width: 100%; box-sizing: border-box; }
        .btn { background: #007bff; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <header><h1><?php echo $title; ?></h1></header>
    <nav>
        <a href="/">Beranda</a>
        <a href="/data">Data Nilai</a>
    </nav>
    <div class="container">
        <form method="POST" action="/update/<?php echo $apotek->id; ?>">
            @csrf
            <table>
                <tr>
                    <td>Nama Apotek</td>
                    <td><input type="text" name="name" value="<?php echo $apotek->name; ?>" required></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td><input type="text" name="alamat" value="<?php echo $apotek->alamat; ?>" required></td>
                </tr>
                <?php foreach($apotek->criteriaRatings as $key => $r): ?>
                <tr>
                    <td><?php echo $r->criteria->nama_kriteria; ?> (Bobot: <?php echo $r->criteria->bobot; ?>)</td>
                    <td><input type="number" step="0.001" name="nilai[]" value="<?php echo $r->nilai; ?>" min="0" max="1" placeholder="0.001 - 1.000" required></td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="2"><button type="submit" class="btn">Update Apotek</button></td>
                </tr>
            </table>
        </form>
        <p><strong>Catatan:</strong> Input nilai 0-1. Contoh: 0.85 (85%)</p>
    </div>
</body>
</html>