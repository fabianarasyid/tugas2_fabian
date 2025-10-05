<?php
    $hasil = "";
    $nim = "";
    $nama = "";
    $nilai = "";

    if (isset($_POST['submit'])) {
        $nim = $_POST['nim'];
        $nama = $_POST['nama'];
        $nilai = $_POST['nilai'];

        if ($nilai >= 80) {
            $hasil = "<span class='badge badge-a'>Nilai Anda A (Sangat Baik)</span>";
        } elseif ($nilai >= 60) {
            $hasil = "<span class='badge badge-b'>Nilai Anda B (Cukup)</span>";
        } else {
            $hasil = "<span class='badge badge-c'>Nilai Anda C (Perlu Belajar Lagi)</span>";
        }
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kondisi If Else</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Biodata Mahasiswa</h2>

    <!-- Form input -->
    <form method="post" action="">
        <label for="nim">NIM:</label><br>
        <input type="text" name="nim" id="nim" value="<?php echo $nim; ?>" required><br><br>

        <label for="nama">Nama:</label><br>
        <input type="text" name="nama" id="nama" value="<?php echo $nama; ?>" required><br><br>

        <label for="nilai">Nilai:</label><br>
        <input type="number" name="nilai" id="nilai" value="<?php echo $nilai; ?>" required><br><br>

        <button type="submit" name="submit">Cek Hasil</button>
    </form>

    <!-- Output hasil -->
    <div class="hasil-box">
        <?php
            if (!empty($hasil)) {
                echo "<p><strong>Hasil Penilaian:</strong></p>";
                echo "<p>Nilai: $nilai</p>";
                echo $hasil;
                echo "<hr>";
                echo "<p><strong>NIM:</strong> $nim | <strong>Nama:</strong> $nama</p>";
            }
        ?>
    </div>
</div>
</body>
</html>
