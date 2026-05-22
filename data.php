<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lomba Desain - Data Peserta</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        p { line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Deskripsi Lomba Desain</h1>
    <p>Selamat datang di Lomba Desain Kreatif! Lomba ini bertujuan untuk mengasah kemampuan siswa dalam bidang desain grafis, desain produk, atau desain digital. Peserta akan berkompetisi untuk menciptakan karya inovatif yang menginspirasi dan bermanfaat bagi masyarakat.</p>
    <p>Kriteria penilaian meliputi kreativitas, orisinalitas, dan relevansi dengan tema yang diberikan. Pemenang akan mendapatkan hadiah menarik dan sertifikat penghargaan.</p>
    
    <h2>Data Peserta Lomba</h2>
    <?php
    // Membuat 3 variabel peserta sebagai array multidimensi
    $peserta1 = [
        'nama' => 'Ahmad Rahman',
        'sekolah' => 'SMA Negeri 1 Jakarta',
        'nilai1' => 85,
        'nilai2' => 90,
        'nilai3' => 88
    ];
    
    $peserta2 = [
        'nama' => 'Budi Santoso',
        'sekolah' => 'SMK Teknologi Bandung',
        'nilai1' => 92,
        'nilai2' => 87,
        'nilai3' => 95
    ];
    
    $peserta3 = [
        'nama' => 'Cici Lestari',
        'sekolah' => 'SMA Negeri 2 Surabaya',
        'nilai1' => 78,
        'nilai2' => 82,
        'nilai3' => 80
    ];
    
    // Mengumpulkan semua peserta dalam array
    $peserta = [$peserta1, $peserta2, $peserta3];
    
    // Menggunakan echo untuk menampilkan data peserta dalam tabel HTML
    echo "<table>";
    echo "<tr><th>Nama Peserta</th><th>Asal Sekolah</th><th>Nilai Tahap 1</th><th>Nilai Tahap 2</th><th>Nilai Tahap 3</th><th>Rata-rata Nilai</th></tr>";
    
    foreach ($peserta as $data) {
        $rata_rata = ($data['nilai1'] + $data['nilai2'] + $data['nilai3']) / 3;
        echo "<tr>";
        echo "<td>" . $data['nama'] . "</td>";
        echo "<td>" . $data['sekolah'] . "</td>";
        echo "<td>" . $data['nilai1'] . "</td>";
        echo "<td>" . $data['nilai2'] . "</td>";
        echo "<td>" . $data['nilai3'] . "</td>";
        echo "<td>" . number_format($rata_rata) . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    // Di bawah tabel, tampilkan jumlah seluruh peserta
    $jumlah_peserta = count($peserta);
    echo "<p><strong>Jumlah Seluruh Peserta:</strong> " . $jumlah_peserta . "</p>";

    $nilai_ratasiswa = ($rata_rata / $jumlah_peserta);
    echo "<p><strong>Rata-rata nilai siswa :</strong> " . number_format($nilai_ratasiswa) . "</p>";

    ?>
</body>
</html>
