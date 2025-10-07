<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Stylish PHP</title>

<style>
/* ... (Bagian CSS tetap sama) ... */
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #00C9FF, #92FE9D);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .form-container {
    background: white;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    width: 350px;
    animation: fadeIn 1s ease-in-out;
  }

  @keyframes fadeIn {
    from {opacity: 0; transform: translateY(30px);}
    to {opacity: 1; transform: translateY(0);}
  }

  h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
  }

  input, textarea, select {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border-radius: 10px;
    border: 1px solid #ccc;
    outline: none;
    transition: 0.3s;
  }

  input:focus, textarea:focus, select:focus {
    border-color: #00C9FF;
    box-shadow: 0 0 5px #00C9FF;
  }

  button {
    margin-top: 20px;
    width: 100%;
    padding: 12px;
    border: none;
    background: linear-gradient(45deg, #00C9FF, #92FE9D);
    color: white;
    font-size: 16px;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s;
  }

  button:hover {
    transform: scale(1.05);
    background: linear-gradient(45deg, #92FE9D, #00C9FF);
  }

  .credit {
    text-align: center;
    margin-top: 15px;
    font-size: 13px;
    color: #555;
  }
</style>
</head>
<body>

<div class="form-container">
  <h2>Form Data Mahasiswa</h2>
  
  <form action="tugas2.php" method="POST"> 
    
    <label>Nama Lengkap</label>
    <input type="text" name="nama" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Jenis Kelamin</label>
    <select name="gender" required>
      <option value="">-- Pilih --</option>
      <option value="Laki-laki">Laki-laki</option>
      <option value="Perempuan">Perempuan</option>
    </select>

    <label>Pesan</label>
    <textarea name="pesan" rows="3" placeholder="Tulis pesanmu..."></textarea>

    <button type="submit">Kirim Data</button>
  </form>
  <div class="credit">© 2025 | Form Unik by Rafid Juniantara</div>
</div>

</body>
</html>