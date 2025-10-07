<?php
$nama_alat = isset($_GET['nama_alat']) ? $_GET['nama_alat'] : '';
$merk = isset($_GET['merk']) ? $_GET['merk'] : '';
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '';
$kondisi = isset($_GET['kondisi']) ? $_GET['kondisi'] : '';

echo "Data Alat Medis:<br>";
echo "Nama Alat: " . htmlspecialchars($nama_alat) . "<br>";
echo "Merk: " . htmlspecialchars($merk) . "<br>";
echo "Tahun: " . htmlspecialchars($tahun) . "<br>";
echo "Kondisi: " . htmlspecialchars($kondisi) . "<br>";
?>
