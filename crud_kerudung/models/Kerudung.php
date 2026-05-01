<?php

class Kerudung {

    private $conn;
    private $table = "kerudung";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        return mysqli_query($this->conn, "SELECT * FROM $this->table");
    }

    public function create($nama, $warna, $bahan, $harga, $stok) {
        $query = "INSERT INTO kerudung (nama, warna, bahan, harga, stok)
                  VALUES ('$nama','$warna','$bahan','$harga','$stok')";
        return mysqli_query($this->conn, $query);
    }

    public function delete($id) {
        return mysqli_query($this->conn, "DELETE FROM kerudung WHERE id=$id");
    }

    public function getById($id) {
        return mysqli_query($this->conn, "SELECT * FROM kerudung WHERE id=$id");
    }

    public function update($id, $nama, $warna, $bahan, $harga, $stok) {
        $query = "UPDATE kerudung SET
                    nama='$nama',
                    warna='$warna',
                    bahan='$bahan',
                    harga='$harga',
                    stok='$stok'
                  WHERE id=$id";
        return mysqli_query($this->conn, $query);
    }
}