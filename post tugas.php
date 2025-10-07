<?php
$nama_alat = isset($_POST['nama_alat']) ? $_POST['nama_alat'] : '';
$merk = isset($_POST['merk']) ? $_POST['merk'] : '';
$tahun = isset($_POST['tahun']) ? $_POST['tahun'] : '';
$kondisi = isset($_POST['kondisi']) ? $_POST['kondisi'] : '';

echo "Data Alat Medis:<br>";
echo "Nama Alat: " . htmlspecialchars($nama_alat) . "<br>";
echo "Merk: " . htmlspecialchars($merk) . "<br>";
echo "Tahun: " . htmlspecialchars($tahun) . "<br>";
echo "Kondisi: " . htmlspecialchars($kondisi) . "<br>";
?>