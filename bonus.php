<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Penghitung Nilai Bonus</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        p { line-height: 1.6; }
    </style>
</head>
<body>
    <h1>Halaman Penghitung Nilai Bonus</h1>
    <p>Halaman ini menghitung nilai akhir peserta berdasarkan rata-rata nilai dan kehadiran, kemudian menentukan apakah peserta mendapatkan sertifikat penghargaan.</p>
    
    <?php
    // Membuat dua variabel angka
    $rataNilai = 80;  // Contoh nilai rata-rata
    $kehadiran = 10;  // Contoh nilai kehadiran (dalam persen atau poin)
    
    // Menghitung nilai akhir menggunakan rumus
    $nilaiAkhir = $rataNilai + ($kehadiran * 2);
    
    // Menampilkan hasil perhitungan
    echo "<p><strong>Rata-rata Nilai:</strong> " . $rataNilai . "</p>";
    echo "<p><strong>Kehadiran:</strong> " . $kehadiran . "</p>";
    echo "<p><strong>Nilai Akhir:</strong> " . $nilaiAkhir . "</p>";
    
    // Menggunakan operator perbandingan dan logika (if / else)
    if ($nilaiAkhir >= 85) {
        echo "<p><strong>Selamat! Peserta mendapatkan sertifikat penghargaan.</strong></p>";
    } else {
        echo "<p><strong>Terima kasih telah berpartisipasi.</strong></p>";
    }
    ?>
</body>
</html>
