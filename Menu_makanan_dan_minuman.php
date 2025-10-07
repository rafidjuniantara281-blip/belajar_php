<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menu Makanan dan Minuman Kafe</title>
    
    <style>
        /* Gaya Dasar Serasi dengan Sambutan */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #1f1c2c, #928dabaa);
            color: #ecf0f1;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            text-align: center;
            background: rgba(0, 0, 0, 0.4);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            margin-top: 50px;
        }

        h1 {
            font-size: 2.2em;
            color: #ffcc66;
            border-bottom: 2px solid #ffcc66;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        
        /* --- Gaya Menu (Grid/Card) --- */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            padding: 20px 0;
        }

        .menu-item {
            background: #2c3e50;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s, background 0.3s;
            text-align: left;
        }

        .menu-item:hover {
            transform: translateY(-5px);
            background: #34495e;
        }

        .menu-item h3 {
            color: #3498db;
            margin-top: 0;
            font-size: 1.4em;
        }

        .price {
            font-size: 1.2em;
            font-weight: bold;
            color: #2ecc71;
            margin-top: 10px;
            display: block;
        }

        .category-title {
            text-align: left;
            font-size: 1.8em;
            color: #bdc3c7;
            margin-top: 40px;
            margin-bottom: 15px;
            border-bottom: 1px dashed #7f8c8d;
            padding-bottom: 5px;
            width: 100%;
        }

        /* Tombol Selanjutnya */
        .next-button {
            margin-top: 40px;
            background-color: #3498db;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1.2em;
            transition: background-color 0.3s, transform 0.3s;
        }

        .next-button:hover {
            background-color: #2980b9;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Daftar Menu Makanan dan Minuman Spesial 🍹</h1>
        
        <?php
        // Array Data Menu
        $menu = [
            'Minuman Kopi' => [
                ['nama' => 'Espresso', 'harga' => 15000, 'deskripsi' => 'Shot kopi murni yang intens.'],
                ['nama' => 'Caffe Latte', 'harga' => 28000, 'deskripsi' => 'Kopi susu dengan rasa manis yang seimbang.'],
                ['nama' => 'Es Kopi Susu Gula Aren', 'harga' => 22000, 'deskripsi' => 'Kopi kekinian dengan pemanis alami.'],
            ],
            'Minuman Non-Kopi' => [
                ['nama' => 'Teh Tarik', 'harga' => 18000, 'deskripsi' => 'Teh berbusa dengan rempah.'],
                ['nama' => 'Matcha Latte Dingin', 'harga' => 30000, 'deskripsi' => 'Matcha premium yang menyegarkan.'],
            ],
            'Makanan Ringan' => [
                ['nama' => 'Croissant Cokelat', 'harga' => 18000, 'deskripsi' => 'Roti Prancis renyah dengan isian cokelat lumer.'],
                ['nama' => 'Kentang Goreng Keju', 'harga' => 20000, 'deskripsi' => 'Kentang renyah disajikan dengan saus keju spesial.'],
            ]
        ];
        
        // Loop untuk menampilkan setiap kategori dan item
        foreach ($menu as $kategori => $items) {
            echo '<div class="category-title">' . $kategori . '</div>';
            echo '<div class="menu-grid">';
            
            foreach ($items as $item) {
                echo '<div class="menu-item">';
                echo '<h3>' . htmlspecialchars($item['nama']) . '</h3>';
                echo '<p>' . htmlspecialchars($item['deskripsi']) . '</p>';
                $harga_rp = 'Rp ' . number_format($item['harga'], 0, ',', '.');
                echo '<span class="price">' . $harga_rp . '</span>';
                echo '</div>';
            }
            
            echo '</div>';
        }
        ?>

        <button class="next-button" onclick="goToNextSlide()">Lanjut ke Halaman Pemesanan</button>
    </div>

    <script>
        // Fungsi JavaScript untuk mengarahkan ke halaman pemesanan
        function goToNextSlide() {
            window.location.href = 'halaman_pemesanan_lanjutan.php'; 
        }
    </script>
</body>
</html>