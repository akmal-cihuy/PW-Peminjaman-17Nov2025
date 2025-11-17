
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

if ($item['stok'] <= 0) {
  echo "Peminjaman gagal: Stok habis.";
  exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  header("Location: proses_pinjam.php?nama_barang=$nama_barang");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Barang</title>
</head>
<body>
    <h1>Pinjam Barang: <?php echo $item['nama_barang']; ?></h1>
    <p>Stok saat ini: <?php echo $item['stok']; ?></p>
    <form method="POST">
        <input type="hidden" name="nama_barang" value="<?php echo $nama_barang; ?>">
        <button type="submit">Konfirmasi Peminjaman</button>
    </form>
    <button><a href="barang.php">Kembali</a></button>
    
</body>
</html>
