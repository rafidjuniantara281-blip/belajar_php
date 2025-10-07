<?php
// =========================================================================
// 1. DATA DAN LOGIKA APLIKASI
// =========================================================================

// --- Data Menu dan Harga ---
$menu_mapping = [
    'espresso' => 'Espresso',
    'latte' => 'Caffe Latte Dingin',
    'gula_aren' => 'Es Kopi Susu Gula Aren',
    'teh_tarik' => 'Teh Tarik',
    'matcha' => 'Matcha Latte Premium',
    'croissant' => 'Croissant Cokelat',
    'kentang' => 'Kentang Goreng Keju'
];
$menu_prices = [
    'espresso' => 15000,
    'latte' => 28000,
    'gula_aren' => 22000,
    'teh_tarik' => 18000,
    'matcha' => 30000,
    'croissant' => 18000,
    'kentang' => 20000
];

$total_bayar = 0;
$items_selected = [];
$uang_bayar = 0;
$kembalian = null;
$error_message = '';

// --- Manajemen Status/Tahapan (Step) Aplikasi ---
// Default state adalah 'welcome' (Sambutan)
$current_step = $_POST['step'] ?? 'welcome';

// Jika ada data item sebelumnya, muat ulang (untuk step pembayaran)
if (isset($_POST['detail_item'])) {
    $items_selected = json_decode(urldecode($_POST['detail_item']), true);
}
// Jika ada total bayar dari step sebelumnya, muat ulang
if (isset($_POST['total_bayar'])) {
    $total_bayar = (int)$_POST['total_bayar'];
}


// --- Logika Pemrosesan: Dari Pemesanan ke Pembayaran ---
if ($current_step === 'calculate') {
    $quantities = $_POST['quantity'] ?? [];
    $valid_order_found = false;
    $new_items_selected = [];

    foreach ($quantities as $item_key => $quantity) {
        if (is_numeric($quantity) && $quantity > 0 && isset($menu_prices[$item_key])) {
            $valid_order_found = true;
            $unit_price = $menu_prices[$item_key];
            $subtotal = $unit_price * $quantity;
            $total_bayar += $subtotal;
            
            $new_items_selected[] = [
                'nama' => $menu_mapping[$item_key], 
                'harga' => $unit_price,
                'qty' => (int)$quantity,
                'subtotal' => $subtotal
            ];
        }
    }
    
    if ($valid_order_found) {
        $items_selected = $new_items_selected;
        $current_step = 'payment_form'; // Lanjut ke form pembayaran
    } else {
        $error_message = "❌ Pesanan Gagal! Anda belum memasukkan kuantitas (jumlah > 0) untuk menu apa pun.";
        $current_step = 'ordering'; // Tetap di form pemesanan
    }
}

// --- Logika Pemrosesan: Pembayaran ---
if ($current_step === 'pay') {
    $uang_bayar = (int)$_POST['uang_bayar'];
    
    if ($uang_bayar >= $total_bayar && $total_bayar > 0) {
        $kembalian = $uang_bayar - $total_bayar;
        $current_step = 'confirmation'; // Lanjut ke konfirmasi sukses
    } elseif ($total_bayar > 0) {
        $error_message = "❌ Jumlah uang kurang! Silakan masukkan jumlah yang cukup.";
        $current_step = 'payment_form'; // Tetap di form pembayaran
    } else {
        // Kasus seharusnya tidak terjadi jika alur diikuti, tapi ini pencegahan
        $error_message = "Tidak ada tagihan yang harus dibayar.";
        $current_step = 'ordering'; 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kafe All-in-One</title>
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://picsum.photos/1200/800/?random=coffee-shop') no-repeat center center fixed; 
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
            background: rgba(44, 62, 80, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.6);
            margin-top: 50px;
        }

        h1 {
            font-size: 2.5em;
            color: #ffcc66;
            border-bottom: 2px solid #ffcc66;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        
        /* Gaya Welcome */
        .coffee-cartoon {
            font-size: 5em;
            margin: 30px 0;
            display: inline-block;
        }

        /* Gaya Form Pemesanan */
        .order-section {
            text-align: left;
            padding: 20px;
            border: 1px solid #34495e;
            border-radius: 10px;
            margin-bottom: 25px;
            background: #2c3e50;
        }
        .order-section h3 {
            color: #3498db;
            margin-top: 0;
            margin-bottom: 15px;
        }
        .item-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 10px 0;
            padding: 5px 0;
            border-bottom: 1px dotted #34495e;
        }
        .price {
            color: #ffcc66;
            font-weight: bold;
            margin-left: 15px;
            width: 100px;
            text-align: right;
        }
        .quantity-input {
            width: 60px;
            padding: 5px;
            border-radius: 5px;
            border: 1px solid #34495e;
            background: #1f1c2c;
            color: #ecf0ff;
            text-align: center;
            margin-left: 10px;
        }

        /* Gaya Tombol */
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
            text-decoration: none; /* Untuk tombol A */
            display: inline-block;
        }

        .submit-button:hover {
            background-color: #27ae60;
            transform: scale(1.02);
        }
        .welcome-button { background-color: #4CAF50; }
        .calculate-button { background-color: #3498db; }
        .pay-button { background-color: #ffcc66; color: #1f1c2c; }
        .restart-button { background-color: #e74c3c; }


        /* Gaya Hasil Pembayaran */
        .result-box {
            margin-top: 30px;
            background: #34495e;
            padding: 25px;
            border-radius: 10px;
            text-align: left;
            width: 100%;
        }
        .total-amount {
            font-size: 2.5em;
            color: #2ecc71;
            font-weight: bold;
            margin: 15px 0;
            text-align: center;
        }
        .error-message {
            background: #c0392b;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
        }
        .thank-you {
            font-size: 1.8em;
            color: #3498db;
            margin-top: 40px;
        }
        .result-kembalian {
            margin-top: 30px;
            padding: 25px;
            border-radius: 10px;
            background: #2ecc71;
            color: #1f1c2c;
            text-align: center;
        }
        .receipt-line {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px dotted #34495e;
            padding: 5px 0;
        }
    </style>
</head>
<body>

    <div class="container">
        <?php if ($current_step === 'welcome'): ?>
            <h1>Haiii Selamat Datang di Kafe Kami! 👋</h1>
            <div class="coffee-cartoon">☕</div>
            <h2>Mau pilih menu makan dan minuman apa saja nichh?</h2>
            
            <form action="" method="POST">
                <input type="hidden" name="step" value="ordering">
                <button type="submit" class="submit-button welcome-button">Pilih Menu Sekarang!</button>
            </form>

        <?php elseif ($current_step === 'ordering'): ?>
            <h1>Pemesanan Menu Kafe</h1>
            <?php if ($error_message): ?>
                <div class="error-message"><?= $error_message ?></div>
            <?php endif; ?>
            
            <form action="" method="POST">
                <input type="hidden" name="step" value="calculate">
                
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

                <button type="submit" class="submit-button calculate-button">Hitung Total Pesanan!</button>
            </form>

        <?php elseif ($current_step === 'payment_form'): ?>
            <h1>Proses Pembayaran Kafe 💵</h1>
            <?php if ($error_message): ?>
                <div class="error-message"><?= $error_message ?></div>
            <?php endif; ?>
            
            <div class="result-box">
                <h2>Total Pesanan Anda</h2>
                <?php foreach ($items_selected as $item): ?>
                    <div class="receipt-line">
                        <span><?= htmlspecialchars($item['nama']) ?> (<?= $item['qty'] ?>x)</span>
                        <span>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                    </div>
                <?php endforeach; ?>
                <div class="total-amount">
                    Rp <?= number_format($total_bayar, 0, ',', '.') ?>
                </div>
            </div>

            <form action="" method="POST">
                <input type="hidden" name="step" value="pay">
                <input type="hidden" name="total_bayar" value="<?= $total_bayar ?>">
                <input type="hidden" name="detail_item" value="<?= urlencode(json_encode($items_selected)) ?>">
                
                <p>Masukkan Jumlah Uang Tunai yang Dibayarkan (Min: Rp <?= number_format($total_bayar, 0, ',', '.') ?>):</p>
                <input type="number" name="uang_bayar" min="<?= $total_bayar ?>" placeholder="Contoh: <?= $total_bayar + 5000 ?>" required style="width: 80%; padding: 15px; border-radius: 8px; font-size: 1.2em; text-align: center;">
                
                <button type="submit" class="submit-button pay-button">Bayar Sekarang</button>
            </form>

        <?php elseif ($current_step === 'confirmation'): ?>
            <h1>Pembayaran Selesai!</h1>

            <div class="result-kembalian">
                <h2>Pembayaran Berhasil!</h2>
                <p style="font-size: 1.2em;">Uang Diterima: Rp <?= number_format($uang_bayar, 0, ',', '.') ?></p>
                <h1 style="color: #1f1c2c; margin: 10px 0;">Kembalian: Rp <?= number_format($kembalian, 0, ',', '.') ?></h1>
            </div>
            
            <p class="thank-you">Terima Kasih Atas Kunjungan Anda! 👋</p>
            
            <form action="" method="POST">
                <input type="hidden" name="step" value="welcome">
                <button type="submit" class="submit-button restart-button">Mulai Pesanan Baru</button>
            </form>

        <?php endif; ?>
    </div>
</body>
</html>