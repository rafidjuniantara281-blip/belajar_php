<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Formulir POST - Data Lengkap</title>
</head>
<body>
    <h2>Formulir Pengiriman Data (POST)</h2>
    <form action="post.php" method="POST">
        
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" required><br><br>
        
        <label for="alamat">Alamat:</label>
        <input type="text" id="alamat" name="alamat" required><br><br>
        
        <label for="ttl">Tempat Tanggal Lahir:</label>
        <input type="text" id="ttl" name="ttl" placeholder="Contoh: Purwokerto, 01-01-2000" required><br><br>
        
        <label for="hp">Nomor HP:</label>
        <input type="text" id="hp" name="hp" required><br><br>
        
        <label for="nim">NIM:</label>
        <input type="text" id="nim" name="nim" required><br><br>
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>
        
        <input type="submit" value="Kirim Data dengan POST">
    </form>
</body>
</html>