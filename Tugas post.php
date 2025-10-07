
<!DOCTYPE html>
<html>
<head>
  <title>Form Data Alat Medis</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; }
    .container { background: #fff; max-width: 400px; margin: 40px auto; padding: 30px 40px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    h1 { text-align: center; color: #0077cc; }
    label { display: block; margin-top: 15px; font-weight: bold; }
    input, select { width: 100%; padding: 8px; margin-top: 5px; border-radius: 5px; border: 1px solid #ccc; }
    input[type="submit"] { background: #0077cc; color: #fff; border: none; margin-top: 20px; cursor: pointer; }
    input[type="submit"]:hover { background: #005fa3; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Data Alat Medis</h1>
    <form action="post tugas.php" method="post">
      <label for="nama_alat">Nama Alat</label>
      <input type="text" id="nama_alat" name="nama_alat" required>

      <label for="merk">Merk</label>
      <input type="text" id="merk" name="merk" required>

      <label for="tahun">Tahun</label>
      <input type="number" id="tahun" name="tahun" min="1900" max="2099" required>

      <label for="kondisi">Kondisi</label>
      <select id="kondisi" name="kondisi" required>
        <option value="Baik">Baik</option>
        <option value="Rusak">Rusak</option>
        <option value="Perlu Perbaikan">Perlu Perbaikan</option>
      </select>

      <input type="submit" value="Kirim">
    </form>
  </div>
</body>
</html>
