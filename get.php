<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Diterima - Dark Mode Neon</title>
    <style>
        /* Palet Warna: Dark Grey (#121212), Abu-abu tua (#1e1e1e), Hijau Neon (#00FF99) */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #121212; /* Hampir Hitam */
            color: #E0E0E0; /* Teks Putih Keabu-abuan */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .data-container {
            background-color: #1e1e1e; /* Kotak Konten Abu-abu Tua */
            padding: 40px;
            border-radius: 12px;
            /* Shadow Hijau Neon yang lebih kuat */
            box-shadow: 0 0 30px rgba(0, 255, 153, 0.4); 
            width: 100%;
            max-width: 550px;
            border: 1px solid #333;
            text-align: left;
            animation: fadeIn 0.8s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            text-align: center;
            color: #00FF99; /* Aksen Hijau Neon Terang */
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 700;
        }

        .data-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px dotted #333; /* Garis pemisah halus */
        }
        .data-item:last-child {
            border-bottom: none;
        }

        .label {
            font-weight: bold;
            color: #ccc;
            width: 40%;
            font-size: 0.95em;
        }
        
        .value {
            color: #00FF99; /* Nilai Data menggunakan Hijau Neon */
            font-family: 'Consolas', monospace; /* Font Monospace untuk tampilan seperti data kode */
            width: 60%;
            text-align: right;
            font-size: 0.95em;
        }

        .link-back {
            display: inline-block;
            margin-top: 30px;
            background-color: #00FF99; /* Tombol Hijau Neon */
            color: #121212;
            padding: 15px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            text-transform: uppercase;
            transition: background-color 0.3s, transform 0.3s;
            box-shadow: 0 0 15px rgba(0, 255, 153, 0.4);
        }

        .link-back:hover {
            background-color: #00E588;
            transform: translateY(-2px);
        }
        .info-url {
            margin-bottom: 20px; 
            font-style: italic; 
            color: #777; 
            text-align: center;
        }
    </style>
</head>
<body>

<div class="data-container">
    <h2>Data Pengiriman Berhasil (GET)</h2>
    
    <?php
    // Cek apakah data sudah dikirim
    if (!empty($_GET)) {
        echo '<div class="info-url">';
        echo 'Perhatikan URL di atas: Data Anda terlampir sebagai parameter. (Metode GET)';
        echo '</div>';

        // Daftar label yang akan ditampilkan
        $labels = [
            'nama' => 'Nama Lengkap',
            'alamat' => 'Alamat Tinggal',
            'ttl' => 'Tempat, Tgl Lahir',
            'hp' => 'Nomor HP',
            'nim' => 'Nomor Induk Mahasiswa (NIM)',
            'email' => 'Alamat Email'
        ];
        
        // Loop melalui data yang dikirim dan tampilkan
        foreach ($labels as $key => $label) {
            $value = isset($_GET[$key]) ? htmlspecialchars($_GET[$key]) : "Data Kosong";
            echo '<div class="data-item">';
            echo '<span class="label">' . $label . ':</span>';
            echo '<span class="value">' . $value . '</span>';
            echo '</div>';
        }
    } else {
        echo '<div style="color: #e74c3c; text-align: center;">Tidak ada data yang diterima. Silakan isi formulir terlebih dahulu.</div>';
    }
    ?>
</div>

<a href="form_get_dark.html" class="link-back">Kembali ke Formulir</a>

</body>
</html>
