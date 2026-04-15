<?php
include 'koneksi.php';

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

if (isset($_POST['tambah'])) {
    $_SESSION['keranjang'][] = [
        'produk_id' => $_POST['produk_id'],
        'jumlah' => $_POST['jumlah']
    ];
}

$produk = $conn->query("SELECT * FROM produk");
?>

<h2>TRANSAKSI</h2>
<a href="dashboard.php">Kembali</a>

<form method="POST">
    <table border="1">
        <tr><td>Nama</td><td><input name="pelanggan" required></td></tr>
        <tr>
            <td>Produk</td>
        <td>
            <select name="produk_id">
                <?php while($p=$produk->fetch_assoc()) { ?>
                <option value="<?=$p['id']?>"><?=$p['nama']?> | Stok: <?=$p['stok']?></option>
<?php 
} 
?>
</select>
</td>
</tr>

<tr><td>Jumlah</td><td><input type="number" name="jumlah"></td></tr>

<tr><td colspan="2"><button name="tambah">Tambah</button></td></tr>
</table>
</form>

<h3>Keranjang</h3>

<table border="1">
    <tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th></tr>

<?php
$total = 0;
foreach ($_SESSION['keranjang'] as $k) {
    $p = $conn->query("SELECT * FROM produk WHERE id=".$k['produk_id'])->fetch_assoc();
    $sub = $p['harga'] * $k['jumlah'];
    $total += $sub;
?>
<tr>
    <td><?=$p['nama']?></td>
    <td><?=$k['jumlah']?></td>
    <td><?=$sub?></td>
</tr>
<?php 
} 
?>
</table>

<p>Total: <b><?=$total?></b></p>

<form method="POST" action="proses_transaksi.php">
    <input type="hidden" name="pelanggan">
    <button name="checkout">Checkout</button>
</form>