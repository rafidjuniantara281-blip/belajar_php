<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Data Mahasiswa - Dark Mode Minimalis</title>
    <style>
        /* Palet Warna: Dark Grey (#1e1e1e), Light Grey (#ccc), Teal/Cyan (#00FFFF) */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #121212; /* Hampir Hitam */
            color: #E0E0E0; /* Teks Putih Keabu-abuan */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .form-container {
            background-color: #1e1e1e; /* Kotak Formulir Abu-abu Tua */
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.2); /* Shadow Cyan Lembut */
            width: 100%;
            max-width: 450px;
            border: 1px solid #333;
        }

        h2 {
            text-align: center;
            color: #00FFFF; /* Aksen Cyan Terang */
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #ccc;
            font-size: 0.9em;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #333;
            border-radius: 6px;
            background-color: #2b2b2b; /* Input lebih gelap */
            color: #E0E0E0;
            box-sizing: border-box; /* Penting agar padding tidak menambah lebar */
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input:focus {
            border-color: #00FFFF;
            box-shadow: 0 0 8px rgba(0, 255, 255, 0.5);
            outline: none;
        }

        input[type="submit"] {
            background-color: #00FFFF; /* Tombol Cyan */
            color: #1e1e1e;
            padding: 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.1em;
            font-weight: bold;
            transition: background-color 0.3s, transform 0.3s;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #00E5E5;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Formulir Pengiriman Data (GET)</h2>
    <form action="get.php" method="GET">
        
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" required>
        
        <label for="alamat">Alamat:</label>
        <input type="text" id="alamat" name="alamat" required>
        
        <label for="ttl">Tempat Tanggal Lahir:</label>
        <input type="text" id="ttl" name="ttl" placeholder="Contoh: Purwokerto, 01-01-2000" required>
        
        <label for="hp">Nomor HP:</label>
        <input type="text" id="hp" name="hp" required>
        
        <label for="nim">NIM:</label>
        <input type="text" id="nim" name="nim" required>
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
        
        <input type="submit" value="Kirim Data dengan GET">
    </form>
</div>

</body>
</html>