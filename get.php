
<?php
    $nama = isset($_GET['nama']) ? $_GET['nama'] : '';
    $nilai = isset($_GET['nilai']) ? $_GET['nilai'] : '';
    $alamat = isset($_GET['alamat']) ? $_GET['alamat'] : '';
    $nim = isset($_GET['nim']) ? $_GET['nim'] : '';
    $tanggal_lahir = isset($_GET['tanggal_lahir']) ? $_GET['tanggal_lahir'] : '';
    $tempat_lahir = isset($_GET['tempat_lahir']) ? $_GET['tempat_lahir'] : '';
    $jenis_kelamin = isset($_GET['jenis_kelamin']) ? $_GET['jenis_kelamin'] : '';

    echo "Nama: $nama<br>";
    echo "Nilai: $nilai<br>";
    echo "Alamat: $alamat<br>";
    echo "NIM: $nim<br>";
    echo "Tanggal Lahir: $tanggal_lahir<br>";
    echo "Tempat Lahir: $tempat_lahir<br>";
    echo "Jenis Kelamin: $jenis_kelamin<br>";
?>