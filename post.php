<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hasil POST - Data Lengkap</title>
</head>
<body>
    <h2>Data Diterima Melalui Metode POST</h2>
    <?php
    if (isset($_POST['nama'])) {
        // Ambil data baru
        $nama  = $_POST['nama'] ?? 'N/A';
        $alamat = $_POST['alamat'] ?? 'N/A';
        $ttl = $_POST['ttl'] ?? 'N/A';
        $hp = $_POST['hp'] ?? 'N/A';
        $nim = $_POST['nim'] ?? 'N/A';
        
        // Ambil data lama
        $email = $_POST['email'] ?? 'N/A';
    ?>
        <p>Nama: <b><?= htmlspecialchars($nama) ?></b></p>
        <p>Alamat: <b><?= htmlspecialchars($alamat) ?></b></p>
        <p>Tempat Tanggal Lahir: <b><?= htmlspecialchars($ttl) ?></b></p>
        <p>Nomor HP: <b><?= htmlspecialchars($hp) ?></b></p>
        <p>NIM: <b><?= htmlspecialchars($nim) ?></b></p>
        <p>Email: <b><?= htmlspecialchars($email) ?></b></p>
    <?php
    } else {
    ?>
        <p>Data belum diterima. Silakan isi <a href="formpost.php">formulir POST</a> terlebih dahulu.</p>
    <?php
    }
    ?>
</body>
</html>