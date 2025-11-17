<?php
include 'konek.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email'");
$data = mysqli_fetch_array($query);

 if ($data) {
        if ($password == $data['password']) {
        header("location:barang.php");
        } else {
            echo "<h3>Password salah!</h3>";
        }
        } else {
            echo "<h3>Email tidak ditemukan!</h3>";
        }

?>
