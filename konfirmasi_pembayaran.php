<?php
// Tangkap data dari halaman sebelumnya
$total_bayar = $_POST['total_bayar'] ?? 0;
// Tangkap detail item (untuk tampilan)
$detail_item_encoded = $_POST['detail_item'] ?? '[]';
$items_selected = json_decode(urldecode($detail_item_encoded), true);

$uang_bayar = 0;
$kembalian = null;
$error_pembayaran = '';

// Proses pembayaran jika form ini di-submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['uang_bayar'])) {
    $uang_bayar = (int)$_POST['uang_bayar'];
    
    // Pastikan total_bayar > 0 agar tidak terjadi kesalahan jika ada yang mengakses langsung
    if ($total_bayar > 0 && $uang_bayar >= $total_bayar) {
        $kembalian = $uang_bayar - $total_bayar;
    } elseif ($total_bayar > 0 && $uang_bayar < $total_bayar) {
        $error_pembayaran = "Jumlah uang kurang! Silakan masukkan jumlah yang cukup.";
    } elseif ($total_bayar == 0) {
        $error_pembayaran = "Tidak ada pesanan yang perlu dibayar.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran & Kembalian</title>
    
    <style>
        /* Gaya Serasi dengan Tema Kafe */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://picsum.photos/1200/800/?random=receipt') no-repeat center center fixed; 
            background-size: cover;
            color: #ecf0ff;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 90%;
            max-width: 600px;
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

        /* --- Detail Pesanan (Virtual Receipt) --- */
        .receipt-box {
            background: #2c3e50;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            text-align: left;
        }
        .receipt-box h3 {
            color: #3498db;
            text-align: center;
            margin-top: 0;
        }
        .item-line {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px dotted #34495e;
            padding: 5px 0;
        }
        .final-total {
            font-size: 1.5em;
            color: #2ecc71;
            font-weight: bold;
            text-align: right;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 2px solid #34495e;
        }

        /* --- Form Pembayaran --- */
        .payment-form input[type="number"] {
            width: 80%;
            padding: 15px;
            font-size: 1.2em;
            border-radius: 8px;
            border: 1px solid #34495e;
            background: #1f1c2c;
            color: #ecf0ff;
            text-align: center;
            margin-top: 10px;
        }

        .submit-button {
            margin-top: 20px;
            background-color: #ffcc66;
            color: #1f1c2c;
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1.2em;
            font-weight: bold;
            transition: background-color 0.3s;
            width: 100%;
        }
        .submit-button:hover {
            background-color: #f39c12;
        }

        .result-kembalian {
            margin-top: 30px;
            padding: 25px;
            border-radius: 10px;
            background: #2ecc71; /* Hijau Sukses */
            color: #1f1c2c;
        }
        .result-kembalian h2 {
            margin-top: 0;
            color: #1f1c2c;
        }
        .error-message {
            background: #c0392b;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .thank-you {
            font-size: 1.8em;
            color: #3498db;
            margin-top: 40px;
            animation: pulse 1s infinite alternate;
        }
        @keyframes pulse {
            from { transform: scale(1); }
            to { transform: scale(1.05); }
        }
        
        .nav-button {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 25px;
            border-radius: 8px;
            background-color: #e74c3c; /* Merah untuk Aksi Utama */
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s, transform 0.3s;
        }
        .nav-button:hover {
            background-color: #c0392b;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Proses Pembayaran Kafe 💵</h1>

        <div class="receipt-box">
            <h3>Tagihan Pesanan Anda</h3>
            <?php foreach ($items_selected as $item): ?>
                <div class="item-line">
                    <span><?= htmlspecialchars($item['nama']) ?> (<?= $item['qty'] ?>x)</span>
                    <span>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                </div>
            <?php endforeach; ?>
            <div class="final-total">
                Total Tagihan: Rp <?= number_format($total_bayar, 0, ',', '.') ?>
            </div>
        </div>

        <?php if ($kembalian !== null): ?>
            <div class="result-kembalian">
                <h2>Pembayaran Berhasil!</h2>
                <p style="font-size: 1.2em;">Uang Diterima: Rp <?= number_format($uang_bayar, 0, ',', '.') ?></p>
                <h1 style="color: #1f1c2c; margin: 10px 0;">Kembalian: Rp <?= number_format($kembalian, 0, ',', '.') ?></h1>
            </div>
            <p class="thank-you">Terima Kasih Atas Kunjungan Anda! 👋</p>
            <a href="cafe_sambutan.html" class="nav-button">Mulai Pesanan Baru</a>
            
        <?php else: ?>
            <?php if ($error_pembayaran): ?>
                <div class="error-message"><?= $error_pembayaran ?></div>
            <?php endif; ?>

            <?php if ($total_bayar > 0): ?>
                <form action="" method="POST" class="payment-form">
                    <input type="hidden" name="total_bayar" value="<?= $total_bayar ?>">
                    <input type="hidden" name="detail_item" value="<?= urlencode(json_encode($items_selected)) ?>">
                    
                    <p>Masukkan Jumlah Uang Tunai yang Dibayarkan (Min: Rp <?= number_format($total_bayar, 0, ',', '.') ?>):</p>
                    <input type="number" name="uang_bayar" min="<?= $total_bayar ?>" placeholder="Contoh: <?= $total_bayar + 5000 ?>" required>
                    
                    <button type="submit" class="submit-button">Bayar Sekarang</button>
                </form>
            <?php else: ?>
                <div class="error-message">Tagihan Anda Rp 0. Silakan kembali ke menu pemesanan.</div>
                <a href="halaman_pemesanan_lanjutan.php" class="nav-button" style="background-color: #3498db;">Kembali ke Pemesanan</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>