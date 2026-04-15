<?php
include 'koneksi.php';

$keranjang = $_SESSION['keranjang'];

$conn->begin_transaction();

try {

    $total = 0;

    foreach ($keranjang as $k) {
        $p = $conn->query("SELECT * FROM produk WHERE id=".$k['produk_id']." FOR UPDATE")->fetch_assoc();
        if ($p['stok'] < $k['jumlah']) {
            throw new Exception("Stok kurang");
        }
        $total += $p['harga'] * $k['jumlah'];
    }

    $conn->query("INSERT INTO penjualan (pelanggan,tanggal,total)
                  VALUES ('Umum',CURDATE(),'$total')");

    $id = $conn->insert_id;

    foreach ($keranjang as $k) {
        $p = $conn->query("SELECT * FROM produk WHERE id=".$k['produk_id'])->fetch_assoc();
        $sub = $p['harga'] * $k['jumlah'];

        $conn->query("INSERT INTO detail_penjualan 
        (penjualan_id,produk_id,jumlah,subtotal)
        VALUES ('$id','$k[produk_id]','$k[jumlah]','$sub')");

        $conn->query("UPDATE produk SET stok = stok - $k[jumlah] WHERE id=$k[produk_id]");
    }

    $conn->commit();

    $_SESSION['keranjang'] = [];

    echo "Transaksi berhasil";

} catch (Exception $e) {

    $conn->rollback();
    echo "Gagal: ".$e->getMessage();
}
