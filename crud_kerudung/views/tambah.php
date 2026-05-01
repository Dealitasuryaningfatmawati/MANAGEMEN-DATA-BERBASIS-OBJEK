<?php
require_once "../config/Database.php";
require_once "../models/Kerudung.php";

$db = new Database();
$conn = $db->connect();
$kerudung = new Kerudung($conn);

if (isset($_POST['simpan'])) {
    $kerudung->create(
        $_POST['nama'],
        $_POST['warna'],
        $_POST['bahan'],
        $_POST['harga'],
        $_POST['stok']
    );
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
body { font-family: Arial; background:#f4f6f9; }
.box {
    width:400px;
    margin:80px auto;
    background:white;
    padding:20px;
}
input { width:100%; margin:8px 0; padding:8px; }
button {
    width:100%;
    padding:10px;
    background:green;
    color:white;
}
</style>
</head>

<body>
<div class="box">
<h2>Tambah Kerudung</h2>

<form method="POST">
<input type="text" name="nama" placeholder="Nama">
<input type="text" name="warna" placeholder="Warna">
<input type="text" name="bahan" placeholder="Bahan">
<input type="number" name="harga" placeholder="Harga">
<input type="number" name="stok" placeholder="Stok">
<button name="simpan">Simpan</button>
</form>
</div>
</body>
</html>