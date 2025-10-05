<?php
    $nim = "607062400091";
    $nama = "Fabian Nama Lengkap Anda";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Biodata Mahasiswa</h2>
    <form action="hasil.php" method="post">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        <button type="submit">Login</button>
    </form>
    <footer>
        <p><strong>NIM:</strong> <?php echo $nim; ?> | <strong>Nama:</strong> <?php echo $nama; ?></p>
    </footer>
</div>
</body>
</html>
