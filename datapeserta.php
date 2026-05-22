<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lomba Desain - Data Tim</title>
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
    
    <h2>Data Tim Peserta</h2>
    <?php
    // Membuat array multidimensi untuk data tim
    $tim = [
        [
            'nama_tim' => 'Tim Kreatif',
            'kelas' => 'XII RPL',
            'nama_sekolah' => 'SMA Negeri 1 Jakarta',
            'anggota' => ['Ahmad', 'Budi', 'Cici']
        ],
        [
            'nama_tim' => 'Desain Inovatif',
            'kelas' => 'XI Multimedia',
            'nama_sekolah' => 'SMK Teknologi Bandung',
            'anggota' => ['Dina', 'Eko', 'Fani']
        ],
        [
            'nama_tim' => 'Artisan Digital',
            'kelas' => 'X Desain',
            'nama_sekolah' => 'SMA Negeri 2 Surabaya',
            'anggota' => ['Gina', 'Hadi', 'Ika']
        ]
    ];
    
    // Menggunakan echo untuk menampilkan data tim dalam tabel HTML
    echo "<table>";
    echo "<tr><th>Nama Tim</th><th>Kelas</th><th>Nama Sekolah</th><th>Anggota Tim</th></tr>";
    
    foreach ($tim as $data) {
        echo "<tr>";
        echo "<td>" . $data['nama_tim'] . "</td>";
        echo "<td>" . $data['kelas'] . "</td>";
        echo "<td>" . $data['nama_sekolah'] . "</td>";
        echo "<td>" . implode(', ', $data['anggota']) . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    ?>
</body>
</html>
