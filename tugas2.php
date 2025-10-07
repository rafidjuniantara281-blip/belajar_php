<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Diterima</title>
<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    text-align: center;
    padding-top: 100px;
  }
  .box {
    background: rgba(255,255,255,0.1);
    display: inline-block;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 0 15px rgba(255,255,255,0.3);
    animation: fade 1s ease;
  }
  @keyframes fade {
    from {opacity: 0;}
    to {opacity: 1;}
  }
  h2 { margin-bottom: 20px; }
  a {
    display: inline-block;
    margin-top: 20px;
    color: #fff;
    text-decoration: none;
    border: 1px solid #fff;
    padding: 10px 20px;
    border-radius: 10px;
    transition: 0.3s;
  }
  a:hover {
    background: #fff;
    color: #764ba2;
  }
</style>
</head>
<body>
  <div class="box">
    <?php 
    // Baris ini akan memeriksa: apakah form sudah dikirim?
    // Kita cek apakah kunci 'nama' ada di array $_POST.
    if (isset($_POST['nama'])) {
      
      // Ambil data dengan aman. Jika kunci tidak ada, beri nilai default string kosong ('').
      // Ini mencegah 'Undefined array key' warning.
      $nama   = $_POST['nama'] ?? '';
      $email  = $_POST['email'] ?? '';
      $gender = $_POST['gender'] ?? '';
      $pesan  = $_POST['pesan'] ?? '';
      
    ?>
      <h2>Data Kamu Berhasil Diterima 🎉</h2>
      <p><b>Nama:</b> <?= htmlspecialchars($nama) ?></p>
      <p><b>Email:</b> <?= htmlspecialchars($email) ?></p>
      <p><b>Jenis Kelamin:</b> <?= htmlspecialchars($gender) ?></p>
      <p><b>Pesan:</b> <?= nl2br(htmlspecialchars($pesan)) ?></p>
    <?php
    } else {
    // Tampilkan pesan error jika halaman diakses tanpa pengiriman form.
    ?>
      <h2>Akses Ditolak 🚫</h2>
      <p>Silakan isi form di halaman sebelumnya terlebih dahulu.</p>
    <?php
    }
    ?>

    <a href="form.php">Kembali ke Form</a>
  </div>
</body>
</html>