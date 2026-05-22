<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Looping - Lomba Desain</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        p { line-height: 1.6; }
        ul { list-style-type: none; padding: 0; }
        li { margin-bottom: 10px; padding: 10px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <h1>Halaman Looping - Data Peserta Lomba Desain</h1>
    <p>Halaman ini mendemonstrasikan penggunaan looping di PHP untuk menampilkan data peserta secara otomatis.</p>
    
    <?php
    // Array data peserta
    $peserta = [
        [
            'nama' => 'Ahmad Rahman',
            'sekolah' => 'SMA Negeri 1 Jakarta',
            'nilai1' => 85,
            'nilai2' => 90,
            'nilai3' => 88
        ],
        [
            'nama' => 'Budi Santoso',
            'sekolah' => 'SMK Teknologi Bandung',
            'nilai1' => 92,
            'nilai2' => 87,
            'nilai3' => 95
        ],
        [
            'nama' => 'Cici Lestari',
            'sekolah' => 'SMA Negeri 2 Surabaya',
            'nilai1' => 78,
            'nilai2' => 82,
            'nilai3' => 80
        ]
    ];
    
    // Menggunakan looping for untuk menampilkan data peserta
    echo "<h2>Daftar Peserta Menggunakan Loop For:</h2>";
    echo "<ul>";
    for ($i = 0; $i < count($peserta); $i++) {
        $rata_rata = ($peserta[$i]['nilai1'] + $peserta[$i]['nilai2'] + $peserta[$i]['nilai3']) / 3;
        echo "<li>";
        echo "<strong>Nama:</strong> " . $peserta[$i]['nama'] . "<br>";
        echo "<strong>Sekolah:</strong> " . $peserta[$i]['sekolah'] . "<br>";
        echo "<strong>Rata-rata Nilai:</strong> " . number_format($rata_rata, 2);
        echo "</li>";
    }
    echo "</ul>";
    
    // Menggunakan looping foreach untuk menampilkan data peserta
    echo "<h2>Daftar Peserta Menggunakan Loop Foreach:</h2>";
    echo "<ul>";
    foreach ($peserta as $data) {
        $rata_rata = ($data['nilai1'] + $data['nilai2'] + $data['nilai3']) / 3;
        echo "<li>";
        echo "<strong>Nama:</strong> " . $data['nama'] . "<br>";
        echo "<strong>Sekolah:</strong> " . $data['sekolah'] . "<br>";
        echo "<strong>Rata-rata Nilai:</strong> " . number_format($rata_rata, 2);
        echo "</li>";
    }
    echo "</ul>";
    ?>
</body>
</html>
