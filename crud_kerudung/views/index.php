<?php
require_once "../config/Database.php";
require_once "../models/Kerudung.php";

$db = new Database();
$conn = $db->connect();
$kerudung = new Kerudung($conn);

if (isset($_GET['hapus'])) {
    $kerudung->delete($_GET['hapus']);
    header("Location: index.php");
}

$data = $kerudung->getAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Kerudung</title>
<style>
body { font-family: Arial; background: #f4f6f9; }
.container {
    width: 80%;
    margin: auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
}
h2 { text-align:center; }

a {
    padding: 8px 12px;
    color: white;
    border-radius: 5px;
    text-decoration: none;
}
.btn-tambah { background: green; }
.btn-edit { background: blue; }
.btn-hapus { background: red; }

table {
    width:100%;
    margin-top:15px;
    border-collapse: collapse;
}
th {
    background: #007bff;
    color:white;
    padding:10px;
}
td { padding:10px; text-align:center; }
tr:nth-child(even){ background:#eee; }
</style>
</head>

<body>
<div class="container">
<h2>🧕 Data Kerudung</h2>

<a href="tambah.php" class="btn-tambah">+ Tambah</a>

<table border="1">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Warna</th>
    <th>Bahan</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['warna'] ?></td>
    <td><?= $row['bahan'] ?></td>
    <td><?= $row['harga'] ?></td>
    <td><?= $row['stok'] ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
        <a href="?hapus=<?= $row['id'] ?>" class="btn-hapus">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>
</div>
</body>
</html>