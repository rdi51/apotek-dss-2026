<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; text-align: center; padding: 20px; background: #f5f5f5; }
        
        header { background: #28a745; color: white; padding: 20px; margin: -20px -20px 20px -20px; }
        header h1 { font-size: 20px; }
        
        .menu { margin: 20px 0; }
        .menu a { 
            display: block; 
            padding: 15px; 
            margin: 10px 0; 
            background: #28a745; 
            color: white; 
            text-decoration: none; 
            border-radius: 8px;
            font-size: 16px;
        }
        
        /* Responsive */
        @media (min-width: 600px) {
            .menu a { display: inline-block; width: auto; padding: 15px 30px; margin: 10px; }
        }
    </style>
</head>
<body>
    <header>
        <h1>Sistem Pemilihan Apotek Terbaik</h1>
    </header>
    <div class="menu">
        <a href="/data">📊 Data Nilai</a>
        <a href="/saw">🔢 Metode SAW</a>
        <a href="/topsis">⚖️ Metode TOPSIS</a>
        <a href="/ahp">📈 Metode AHP</a>
    </div>
</body>
</html>