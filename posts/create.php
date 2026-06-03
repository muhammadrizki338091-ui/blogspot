<?php
session_start();

if(!isset($_SESSION['login'])){
    header("location:../auth/login.php");
}

include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Artikel</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="navbar-container">
        <div class="navbar-brand">Simple Blog PHP</div>
        <ul class="navbar-menu">
            <li><a href="../dashboard.php" class="navbar-link">Home</a></li>
            <li><a href="../categories/index.php" class="navbar-link">Kategori</a></li>
            <li><a href="index.php" class="navbar-link active">Artikel</a></li>
            <li><a href="../auth/logout.php" class="navbar-link">Logout</a></li>
        </ul>
    </div>
</nav>

<!-- FORM -->
<div class="container">
    <div class="form-box">
        <h1>Tambah Artikel</h1>
        <p>Buat artikel baru untuk blog Anda.</p>

        <form action="insert.php" method="POST" enctype="multipart/form-data">

            <!-- JUDUL -->
            <div class="input-group">
                <label for="judul">Judul Artikel</label>
                <input type="text" id="judul" name="judul" placeholder="Masukkan judul artikel" required>
            </div>

            <!-- ISI -->
            <div class="input-group">
                <label for="isi">Isi Artikel</label>
                <textarea id="isi" name="isi" rows="10" placeholder="Tulis isi artikel..." required></textarea>
            </div>

            <!-- KATEGORI -->
            <div class="input-group">
                <label for="kategori_id">Kategori</label>
                <select id="kategori_id" name="kategori_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    $kategori = mysqli_query($koneksi,"SELECT * FROM categories");
                    while($k = mysqli_fetch_array($kategori)){
                    ?>
                    <option value="<?php echo $k['id']; ?>"><?php echo $k['nama_kategori']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <!-- GAMBAR -->
            <div class="input-group">
                <label for="gambar">Upload Gambar</label>
                <input type="file" id="gambar" name="gambar" accept="image/*" required>
            </div>

            <!-- BUTTON -->
            <button type="submit" class="btn">Simpan Artikel</button>

        </form>
    </div>
</div>

</body>
</html>