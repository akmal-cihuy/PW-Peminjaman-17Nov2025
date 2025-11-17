<?php
include 'konek.php';

$asset = mysqli_query($koneksi,"SELECT * FROM `user` ");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
        <h2>Form Login</h2>
    <form method="POST" action="proses_login.php">
        <label>E-mail</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>
</body>
</html>
