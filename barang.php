<?php
include 'konek.php';

$asset = mysqli_query($koneksi,"SELECT * FROM `barang` ");
// var_dump($koneksi)
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border=1 cellpadding="10">
        <tr>
            <th>nama barang</th>
            <th>stok</th>
            <th>jumlah</th>
            <th>Aksi</th>
        </tr>
        <?php
            while ($item = mysqli_fetch_assoc($asset)) {


        ?>
        <tr>
            <td><?=$item['nama_barang'] ?></td>
            <td><?=$item['stok'] ?></td>
            <td><?=$item['jumlah'] ?></td>
            <td>
                <a href="pinjam.php?nama_barang=<?php echo urlencode($item['nama_barang']); ?>">peminjaman</a>
                <a href="pengembalian.php?nama_barang=<?php echo urlencode($item['nama_barang']); ?>">pengembalian</a>
            </td>
        </tr>

        <?php
            }
        ?>
    </table>

</body>
</html>