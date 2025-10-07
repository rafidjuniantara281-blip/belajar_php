<?php
// -----------------------------------------------------------
// 1. DATA MENU LENGKAP
// -----------------------------------------------------------

// Mapping untuk menampilkan nama yang rapi di hasil
$menu_mapping = [
    'espresso' => 'Espresso',
    'latte' => 'Caffe Latte Dingin',
    'gula_aren' => 'Es Kopi Susu Gula Aren',
    'teh_tarik' => 'Teh Tarik',
    'matcha' => 'Matcha Latte Premium',
    'croissant' => 'Croissant Cokelat',
    'kentang' => 'Kentang Goreng Keju'
];

// Harga setiap item
$menu_prices = [
    'espresso' => 15000,
    'latte' => 28000,
    'gula_aren' => 22000,
    'teh_tarik' => 18000,
    'matcha' => 30000,
    'croissant' => 18000,
    'kentang' => 20000
];

$total_pesanan = 0;
$items_selected = [];
$valid_order_found = false;

// -----------------------------------------------------------
// 2. PROSES DATA (Ketika Form Dikirim)
// -----------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Mengambil array kuantitas yang diinput
    $quantities = $_POST['quantity'] ?? []; 
    
    foreach ($quantities as $item_key => $quantity) {
        // Pastikan kuantitas adalah angka dan lebih besar dari 0
        if (is_numeric($quantity) && $quantity > 0 && isset($menu_prices[$item_key])) {
            $valid_order_found = true;
            
            $unit_price = $menu_prices[$item_key];
            $subtotal = $unit_price * $quantity;
            
            $total_pesanan += $subtotal;
            
            $items_selected[] = [
                'nama' => $menu_mapping[$item_key], 
                'harga' => $unit_price,
                'qty' => (int)$quantity,
                'subtotal' => $subtotal
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Pemesanan Kafe</title>
    
    <style>
        /* --- Tema Kafe dengan Gambar Latar Belakang --- */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            /* Latar belakang kafe: Dark theme dengan gambar kopi/snack */
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://picsum.photos/1200/800/?random=coffee-and-snack') no-repeat center center fixed; 
            background-size: cover;
            color: #ecf0ff;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 90%;
            max-width: 800px;
            text-align: center;
            background: rgba(44, 62, 80, 0.95); /* Container gelap yang lebih solid */
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.6);
            margin-top: 50px;
        }

        h1 {
            font-size: 2.5em;
            color: #ffcc66; /* Warna kopi latte */
            border-bottom: 2px solid #ffcc66;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        
        /* --- Gaya Formulir Pemesanan --- */
        .order-section {
            text-align: left;
            padding: 20px;
            border: 1px solid #34495e;
            border-radius: 10px;
            margin-bottom: 25px;
            background: #2c3e50;
        }

        .order-section h3 {
            color: #3498db; /* Biru */
            margin-top: 0;
            margin-bottom: 15px;
        }

        .item-row {
            display: flex; /* Menggunakan flexbox untuk mengatur baris */
            justify-content: space-between; /* Memisahkan nama item dan input */
            align-items: center;
            margin: 10px 0;
            padding: 5px 0;
            border-bottom: 1px dotted #34495e;
        }

        .item-info {
            flex-grow: 1; /* Memberikan ruang pada nama item */
        }
        
        .price {
            color: #ffcc66;
            font-weight: bold;
            margin-left: 15px;
            width: 100px; /* Lebar tetap untuk harga */
            text-align: right;
        }
        
        .quantity-input {
            width: 60px; /* Ukuran input kuantitas */
            padding: 5px;
            border-radius: 5px;
            border: 1px solid #34495e;
            background: #1f1c2c;
            color: #ecf0ff;
            text-align: center;
            margin-left: 10px;
        }

        /* --- Tombol Submit --- */
        .submit-button {
            margin-top: 20px;
            background-color: #2ecc71;
            color: #1f1c2c;
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1.2em;
            font-weight: bold;
            transition: background-color 0.3s, transform 0.3s;
            width: 100%;
        }

        .submit-button:hover {
            background-color: #27ae60;
            transform: scale(1.02);
        }

        /* --- Gaya Hasil Pesanan --- */
        .result-box {
            margin-top: 30px;
            background: #34495e;
            padding: 25px;
            border-radius: 10px;
            text-align: left;
            width: 100%;
        }
        .result-box h2 {
            color: #ffcc66;
            text-align: center;
        }
        .total-amount {
            font-size: 2.5em;
            color: #2ecc71;
            font-weight: bold;
            margin: 15px 0;
            text-align: center;
        }
        .forward-button {
            margin-top: 15px;
            background-color: #ffcc66 !important; /* Warna Lanjut ke Pembayaran */
            color: #1f1c2c !important;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Form Pemesanan Cafe & Hitung Total</h1>
        
        <?php
        // -----------------------------------------------------------
        // 3. TAMPILKAN HASIL PERHITUNGAN DAN KIRIM KE SLIDE BERIKUTNYA
        // -----------------------------------------------------------
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            if ($valid_order_found) {
                // Tampilkan Hasil Perhitungan
                echo "<div class='result-box'>";
                echo "<h2>✅ Detail Pesanan Anda</h2>";
                echo "<p style='border-bottom: 1px solid #7f8c8d; padding-bottom: 10px;'>Item yang dipesan:</p>";
                
                // Menampilkan item yang dipilih
                foreach ($items_selected as $item) {
                    echo "<p>";
                    echo "{$item['nama']} ({$item['qty']}x)";
                    echo "<span class='price'>Rp " . number_format($item['subtotal'], 0, ',', '.') . "</span>";
                    echo "</p>";
                }
                
                echo "<hr style='border-color: #7f8c8d; margin-top: 15px;'>";
                echo "<p style='text-align: center; font-size: 1.2em;'>Total Biaya Akhir:</p>";
                echo "<div class='total-amount'>Rp " . number_format($total_pesanan, 0, ',', '.') . "</div>";
                echo "</div>";
                
                // === OTOMATIS FORWARD KE HALAMAN PEMBAYARAN ===
                // Mengirim Total Pesanan dan Detail Item ke konfirmasi_pembayaran.php
                echo "<form action='konfirmasi_pembayaran.php' method='POST' style='margin-top: 20px;'>";
                
                // Input tersembunyi untuk mengirim Total Pesanan
                echo "<input type='hidden' name='total_bayar' value='" . $total_pesanan . "'>";
                // Input tersembunyi untuk mengirim Detail Item (di-encode agar aman)
                echo "<input type='hidden' name='detail_item' value='" . urlencode(json_encode($items_selected)) . "'>";

                // Tombol Lanjut ke Pembayaran
                echo "<button type='submit' class='submit-button forward-button'>Lanjut ke Pembayaran</button>";
                echo "</form>";
                
            } else {
                echo "<div class='result-box' style='background: #c0392b;'><h2>❌ Pesanan Gagal!</h2><p style='text-align: center;'>Anda belum memasukkan kuantitas (jumlah > 0) untuk menu apa pun.</p></div>";
            }
        }
        ?>

        <form action="" method="POST"> 
            
            <div class="order-section">
                <h3>☕ Pilih Minuman Kopi & Non-Kopi</h3>
                <div class="item-list">
                    
                    <div class="item-row">
                        <div class="item-info">Espresso <span class="price">Rp 15.000</span></div>
                        <input type="number" name="quantity[espresso]" min="0" value="0" class="quantity-input">
                    </div>
                    
                    <div class="item-row">
                        <div class="item-info">Caffe Latte Dingin <span class="price">Rp 28.000</span></div>
                        <input type="number" name="quantity[latte]" min="0" value="0" class="quantity-input">
                    </div>

                    <div class="item-row">
                        <div class="item-info">Es Kopi Susu Gula Aren <span class="price">Rp 22.000</span></div>
                        <input type="number" name="quantity[gula_aren]" min="0" value="0" class="quantity-input">
                    </div>

                    <div class="item-row">
                        <div class="item-info">Teh Tarik <span class="price">Rp 18.000</span></div>
                        <input type="number" name="quantity[teh_tarik]" min="0" value="0" class="quantity-input">
                    </div>

                    <div class="item-row">
                        <div class="item-info">Matcha Latte Premium <span class="price">Rp 30.000</span></div>
                        <input type="number" name="quantity[matcha]" min="0" value="0" class="quantity-input">
                    </div>
                    
                </div>
            </div>

            <div class="order-section">
                <h3>🥐 Pilih Snack & Makanan Ringan</h3>
                <div class="item-list">
                    <div class="item-row">
                        <div class="item-info">Croissant Cokelat <span class="price">Rp 18.000</span></div>
                        <input type="number" name="quantity[croissant]" min="0" value="0" class="quantity-input">
                    </div>
                    
                    <div class="item-row">
                        <div class="item-info">Kentang Goreng Keju <span class="price">Rp 20.000</span></div>
                        <input type="number" name="quantity[kentang]" min="0" value="0" class="quantity-input">
                    </div>
                </div>
            </div>

            <button type="submit" class="submit-button">Hitung Total Pesanan!</button>
        </form>
    </div>
</body>
</html>