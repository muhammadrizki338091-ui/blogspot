<?php
include '../config/koneksi.php';

$id = $_GET['id'] ?? '';

if(!$id){
    header("Location: index.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM categories WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(!$row){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">Simple Blog PHP</div>
            <ul class="navbar-menu">
                <li><a href="../dashboard.php" class="navbar-link">Home</a></li>
                <li><a href="index.php" class="navbar-link active">Kategori</a></li>
                <li><a href="../posts/index.php" class="navbar-link">Artikel</a></li>
                <li><a href="../auth/logout.php" class="navbar-link">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- MAIN CONTAINER -->
    <div class="container">
        <div class="form-box">
            <h1>Edit Kategori</h1>
            <p>Perbarui nama kategori</p>

            <form action="update.php" method="POST">

                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                <div class="input-group">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input type="text" id="nama_kategori" name="nama_kategori" value="<?php echo htmlspecialchars($row['nama_kategori']); ?>" placeholder="Masukkan nama kategori" required>
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="submit" class="btn">Update Kategori</button>
                    <a href="index.php" class="btn" style="background:linear-gradient(90deg, #6366f1, #8b5cf6);">Kembali</a>
                </div>

            </form>

        </div>
    </div>

</body>
</html>