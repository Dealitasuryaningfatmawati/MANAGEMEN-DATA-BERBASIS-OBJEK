<?php
class Database {
    public function connect() {
        $conn = mysqli_connect("localhost", "root", "", "db_kerudung");

        if (!$conn) {
            die("Koneksi gagal: " . mysqli_connect_error());
        }

        return $conn;
    }
}