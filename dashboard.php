<?php
include 'koneksi.php';
if (!isset($_SESSION['user'])) header("Location: login.php");
?>

<h2>DASHBOARD</h2>

<p>Login: <?=$_SESSION['user']['username']?></p>

<table border="1">
    <tr>
        <td><a href="produk.php">Produk</a></td>
        <td><a href="transaksi.php">Transaksi</a></td>
        <td><a href="kasir.php">Kasir</a></td>
        <td><a href="logout.php">Logout</a></td>
    </tr>
</table>