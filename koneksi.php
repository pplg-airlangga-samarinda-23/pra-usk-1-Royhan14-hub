<?php
$conn = new mysqli("localhost","root","","kasir");

if ($conn->connect_error) {
    die("Koneksi gagal");
}

session_start();
?>