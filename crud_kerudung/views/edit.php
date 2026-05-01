<?php
require_once "../config/Database.php";
require_once "../models/Kerudung.php";

$db = new Database();
$conn = $db->connect();
$kerudung = new Kerudung($conn);

$id = $_GET['id'];
$data = mysqli_fetch_assoc($kerudung->getById($id));

if (isset($_POST['update'])) {
    $kerudung->update(
        $id,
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
    background:blue;
    color:white;
}
</style>
</head>

<body>
<div class="box">
<h2>Edit Kerudung</h2>

<form method="POST">
<input type="text" name="nama" value="<?= $data['nama'] ?>">
<input type="text" name="warna" value="<?= $data['warna'] ?>">
<input type="text" name="bahan" value="<?= $data['bahan'] ?>">
<input type="number" name="harga" value="<?= $data['harga'] ?>">
<input type="number" name="stok" value="<?= $data['stok'] ?>">
<button name="update">Update</button>
</form>
</div>
</body>
</html>