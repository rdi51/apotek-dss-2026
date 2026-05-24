<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Nilai Apotek</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f4f4f4; }
        header { background: #28a745; color: white; padding: 20px; text-align: center; }
        nav { background: #333; padding: 10px; text-align: center; }
        nav a { color: white; text-decoration: none; margin: 0 15px; }
        .container { width: 80%; margin: 20px auto; background: white; padding: 20px; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #28a745; color: white; }
        .btn { padding: 5px 10px; margin: 2px; text-decoration: none; border-radius: 3px; font-size: 12px; }
        .btn-edit { background: #007bff; color: white; }
        .btn-hapus { background: #dc3545; color: white; }
        .btn-tambah { background: #28a745; color: white; padding: 10px 20px; }
    </style>
</head>
<body>
    <header><h1>Data Nilai 10 Apotek Indonesia</h1></header>
    <nav>
        <a href="/">Beranda</a>
        <a href="/data">Data Nilai</a>
        <a href="/saw">SAW</a>
        <a href="/topsis">TOPSIS</a>
        <a href="/ahp">AHP</a>
    </nav>
    <div class="container">
        <a href="/create" class="btn btn-tambah">+ Tambah Apotek Baru</a>
        
        <h3>Data Kriteria</h3>
        <table>
            <thead>
                <tr>
                    <th>Kriteria</th>
                    <th>Bobot</th>
                    <th>Jenis</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($criterias as $c): ?>
                <tr>
                    <td><?php echo $c->nama_kriteria; ?></td>
                    <td><?php echo $c->bobot; ?></td>
                    <td><?php echo $c->jenis; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3>Data Apotek</h3>
        <table>
            <thead>
                <tr>
                    <th rowspan="2">No</th>
                    <th rowspan="2">Nama Apotek</th>
                    <th rowspan="2">Alamat</th>
                    <th colspan="<?php echo $criterias->count(); ?>">Nilai Kriteria</th>
                    <th rowspan="2">Aksi</th>
                </tr>
                <tr>
                    <?php foreach($criterias as $c): ?>
                    <th><?php echo $c->nama_kriteria; ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($apothekes as $apotek): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $apotek->name; ?></td>
                    <td><?php echo $apotek->alamat; ?></td>
                    <?php foreach($apotek->criteriaRatings as $rating): ?>
                    <td><?php echo $rating->nilai; ?></td>
                    <?php endforeach; ?>
                    <td>
                        <a href="/edit/<?php echo $apotek->id; ?>" class="btn btn-edit">Edit</a>
                        <a href="/delete/<?php echo $apotek->id; ?>" class="btn btn-hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>