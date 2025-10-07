<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .data-box { border: 1px solid #ccc; padding: 15px; width: 300px; margin-bottom: 20px; }
        h2 { color: #0056b3; }
    </style>
</head>
<body>

<?php
// Deklarasi Variabel
$nim = '1202305028';
$nama = 'Rafid Juniantara';
$alamat = 'Cinderejo Lor 1/5, Gilingan, Banjarsari, Surakarta';
$nilai = 90;

echo "<h2>Data Mahasiswa (Output Pertama)</h2>";
echo "<div class='data-box'>";
// Menggunakan sintaks titik (.) untuk penggabungan (concatenation)
echo "NIM : " . $nim . "<br>";
echo "Nama : " . $nama . "<br>";
echo "Alamat : " . $alamat . "<br>";
echo "Nilai : " . $nilai . "<br>"; // Atau bisa juga: echo "Nilai : $nilai <br>";
echo "</div>";

// Karena kode Anda mengulang data yang sama, saya tampilkan sebagai output kedua.
// Dalam praktik nyata, ini biasanya dilakukan dengan Loop atau Function, BUKAN duplikasi.

echo "<h2>Data Mahasiswa (Output Kedua - Duplikasi)</h2>";
echo "<div class='data-box'>";
echo "NIM : " . $nim . "<br>";
echo "Nama : " . $nama . "<br>";
echo "Alamat : " . $alamat . "<br>";
echo "Nilai : " . $nilai . "<br>";
echo "</div>";
?>

</body>
</html>