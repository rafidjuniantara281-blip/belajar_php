<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Aritmatika PHP - Dark Theme</title>
    
    <style>
        /* --- Gaya Latar Belakang & Container (Serasi Kafe) --- */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            /* Latar belakang gelap dengan overlay */
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://picsum.photos/1200/800/?random=abstract-code-bg') no-repeat center center fixed; 
            background-size: cover;
            color: #ecf0ff; /* Teks utama putih kebiruan */
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 90%;
            max-width: 700px;
            background: rgba(44, 62, 80, 0.95); /* Container gelap */
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.6);
            margin-top: 50px;
            text-align: left;
        }

        /* --- Gaya Judul --- */
        h1 {
            font-size: 2.5em;
            color: #ffcc66; /* Warna Kopi Latte */
            text-align: center;
            border-bottom: 2px solid #ffcc66;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        h2 {
            color: #3498db; /* Warna Biru Aksen */
            margin-top: 25px;
            margin-bottom: 15px;
            border-left: 5px solid #3498db;
            padding-left: 10px;
            font-size: 1.8em;
        }
        
        /* --- Gaya Bagian Data --- */
        .data-section {
            background: #2c3e50;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .data-section p {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            margin: 0;
            border-bottom: 1px dotted #34495e;
        }
        .data-section p:last-child {
            border-bottom: none;
        }
        
        /* Gaya untuk nilai (variables) */
        span.value {
            color: #ffcc66; /* Kuning/Kopi */
            font-weight: 600;
        }
        /* Gaya untuk hasil (result) */
        span.result {
            color: #2ecc71; /* Hijau Sukses */
            font-weight: bold;
            font-size: 1.1em;
        }
        
        /* --- Gaya Output Akhir --- */
        .output-akhir {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            border: 1px dashed #7f8c8d;
            border-radius: 10px;
            background: rgba(0, 0, 0, 0.2);
        }
        .output-akhir b {
            color: #e74c3c; /* Merah untuk penekanan */
        }

    </style>
</head>
<body>

    <div class="container">
        <h1>Tugas Pemrograman Web: Tipe Data & Aritmatika</h1>
        
        <?php
        // Deklarasi Variabel
        $a = "5"; 
        $b = "2.5"; 
        $komentar = "Selamat Datang"; 

        echo "<h2>Tipe Data dan Variabel</h2>";
        echo '<div class="data-section">';
        echo '<p><span>Nilai variabel $a:</span> <span class="value">"' . $a . '" (String Numerik)</span></p>';
        echo '<p><span>Nilai variabel $b:</span> <span class="value">"' . $b . '" (String Desimal)</span></p>';
        echo '<p><span>Nilai variabel $komentar:</span> <span class="value">"' . $komentar . '" (String)</span></p>';
        echo '</div>';
        
        // --- Operasi Aritmatika ---
        // PHP secara otomatis mengkonversi String numerik ke tipe data numerik saat operasi aritmatika
        $tambah = $a + $b; 
        $kurang = $a - $b; 
        $kali = $a * $b; 
        $bagi = $a / $b; 

        echo "<h2>Hasil Operasi Aritmatika</h2>";
        echo '<div class="data-section">';
        echo '<p><span>Penjumlahan (' . $a . ' + ' . $b . '):</span> <span class="result">' . $tambah . '</span></p>';
        echo '<p><span>Pengurangan (' . $a . ' - ' . $b . '):</span> <span class="result">' . $kurang . '</span></p>';
        echo '<p><span>Perkalian (' . $a . ' * ' . $b . '):</span> <span class="result">' . $kali . '</span></p>';
        echo '<p><span>Pembagian (' . $a . ' / ' . $b . '):</span> <span class="result">' . $bagi . '</span></p>';
        echo '</div>';

        // --- Output Akhir ---
        $nama = "ITSPKU";
        $garis = "===============================";

        echo '<div class="output-akhir">';
        echo "<b>$garis</b> <br>";
        echo "Komentar: Di Lab <b>$nama</b>. <br>";
        echo "Selamat Belajar Pemrograman Web <br>";
        echo "<b>$garis</b>";
        echo '</div>';
        ?>
    </div>
</body>
</html>