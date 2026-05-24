<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f4f4f4; }
        header { background: #28a745; color: white; padding: 20px; text-align: center; }
        nav { background: #333; padding: 10px; text-align: center; }
        nav a { color: white; text-decoration: none; margin: 0 15px; }
        .container { width: 60%; margin: 20px auto; background: white; padding: 20px; border-radius: 5px; }
        table { width: 100%; }
        td { padding: 10px; }
        input { padding: 8px; width: 100%; box-sizing: border-box; }
        .btn { background: #28a745; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        .btn:hover { background: #218838; }
    </style>
</head>
<body>
    <header><h1><?php echo $title; ?></h1></header>
    <nav>
        <a href="/">Beranda</a>
        <a href="/data">Data Nilai</a>
        <a href="/saw">SAW</a>
    </nav>
    <div class="container">
        <form method="POST" action="/store">
            @csrf
            <table>
                <tr>
                    <td>Nama Apotek</td>
                    <td><input type="text" name="name" placeholder="Contoh: Apotek Sembuh" required></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td><input type="text" name="alamat" placeholder="Contoh: Jakarta" required></td>
                </tr>
                <?php foreach($criterias as $c): ?>
                <tr>
                    <td><?php echo $c->nama_kriteria; ?> (Bobot: <?php echo $c->bobot; ?>)</td>
                    <td><input type="number" step="0.001" name="nilai[]" min="0" max="1" placeholder="0.001 - 1.000" required></td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="2"><button type="submit" class="btn">Simpan Apotek</button></td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>