<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di Cafe</title>
    
    <style>
        /* Gaya Dasar dan Tema Gelap Modern */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #1f1c2c, #928dabaa); /* Background kopi gelap */
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        /* Kontainer Utama */
        .container {
            text-align: center;
            background: rgba(0, 0, 0, 0.4);
            padding: 40px 60px;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            animation: fadeIn 1.5s ease-out;
            max-width: 80%;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Judul Sambutan */
        h1 {
            font-size: 2.5em;
            color: #ffcc66; /* Warna kopi latte */
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        /* --- Elemen Kartun Kopi (Animasi CSS) --- */
        .coffee-cartoon {
            font-size: 5em;
            margin: 30px 0;
            display: inline-block;
            /* Animasi Gerak Naik Turun dan Goyang */
            animation: float 4s ease-in-out infinite, sway 2s ease-in-out infinite alternate;
        }

        /* Keyframes untuk Gerak Naik Turun (Floating) */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        /* Keyframes untuk Gerak Goyang Kiri Kanan */
        @keyframes sway {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(3deg); }
        }
        
        /* Tombol Pindah Slide */
        .next-button {
            background-color: #4CAF50; /* Hijau Segar */
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1.2em;
            transition: background-color 0.3s, transform 0.3s;
        }

        .next-button:hover {
            background-color: #45a049;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="coffee-cartoon" id="coffeeMug">☕</div>
        
        <h1>Haiii Selamat Datang Mau pilih menu makan dan minuman apa saja nichh</h1>
        
        <button class="next-button" onclick="goToNextSlide()">Pilih Menu Sekarang!</button>
    </div>

    <script>
        // FUNGSI INI KINI MENGARAH KE NAMA FILE MENU YANG BARU
        function goToNextSlide() {
            window.location.href = 'Menu_makanan_dan_minuman.php'; 
        }
        
        // --- JavaScript Tambahan: Mengubah Ikon Kopi ---
        const icons = ['☕', '🍮', '🍪', '🍩', '🥐']; // Emoji bertema kafe
        let iconIndex = 0;
        
        setInterval(() => {
            iconIndex = (iconIndex + 1) % icons.length;
            document.getElementById('coffeeMug').textContent = icons[iconIndex];
        }, 1500); // Ganti ikon setiap 1.5 detik
    </script>
</body>
</html>