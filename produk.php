<?php
include 'koneksi.php';

if (isset($_POST['tambah'])) {
    $conn->query("INSERT INTO produk (nama,harga,stok)
                  VALUES ('$_POST[nama]','$_POST[harga]','$_POST[stok]')");
}

if (isset($_GET['hapus'])) {
    $conn->query("DELETE FROM produk WHERE id=".$_GET['hapus']);
}

$data = $conn->query("SELECT * FROM produk");
?>

<h2>DATA PRODUK</h2>
<a href="dashboard.php">Kembali</a>

<form method="POST">
    <table border="1">
        <tr><td>Nama</td><td><input name="nama"></td></tr>
        <tr><td>Harga</td><td><input name="harga"></td></tr>
        <tr><td>Stok</td><td><input name="stok"></td></tr>
        <tr><td colspan="2"><button name="tambah">Tambah</button></td></tr>
    </table>
</form>

<br>

<table border="1">
    <tr>
        <th>ID</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th>
    </tr>

    <?php while($r = $data->fetch_assoc()) { ?>
    <tr>
        <td><?=$r['id']?></td>
        <td><?=$r['nama']?></td>
        <td><?=$r['harga']?></td>
        <td><?=$r['stok']?></td>
        <td><a href="?hapus=<?=$r['id']?>">Hapus</a></td>
    </tr>
<?php 
    }
?>
</table>