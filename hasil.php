<?php
    $nim = "607062400091";
    $nama = "Fabian Nama Lengkap Anda";

    $username = $_POST['username'];
    $password = $_POST['password'];

    $userBenar = "halo";
    $passBenar = "1234";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Hasil Login</h2>
    <?php
        if (($username == $userBenar) && ($password == $passBenar)) {
            echo "<p class='success'>Selamat datang, $username! Login berhasil.</p>";
        } else {
            echo "<p class='error'>Login gagal. Username atau password salah.</p>";
        }
    ?>
    <footer>
        <p><strong>NIM:</strong> <?php echo $nim; ?> | <strong>Nama:</strong> <?php echo $nama; ?></p>
    </footer>
</div>
</body>
</html>
