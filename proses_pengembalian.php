<?php
session_start();
include 'konek.php';


$nama_barang = $_GET['nama_barang'];
$query = mysqli_query($koneksi, "SELECT * FROM barang WHERE nama_barang = '$nama_barang'");
$item = mysqli_fetch_assoc($query);

if (!$item) {
  echo "Barang tidak ditemukan.";
  exit();
}

if ($item['stok'] >= $item['jumlah']) {
  echo "Pengembalian gagal: Stok sudah sama atau lebih dari jumlah.";
  exit();
}

$new_stok = $item['stok'] + 1;
$update = mysqli_query($koneksi, "UPDATE barang SET stok = $new_stok WHERE nama_barang = '$nama_barang'");

if ($update) {
  header("Location: barang.php");
  exit();
} else {
  echo "Gagal memperbarui stok.";
}
?>
