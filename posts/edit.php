<?php
session_start();

if(!isset($_SESSION['login'])){
    header("location:../auth/login.php");
}

include '../config/koneksi.php';
$id = $_GET['id'] ?? '';

if(!$id || !is_numeric($id)){
    header("Location: index.php");
    exit;
}

$post = mysqli_query($koneksi, "SELECT * FROM posts WHERE id = " . (int)$id);
$data = mysqli_fetch_assoc($post);

if(!$data){
    header("Location: index.php");
    exit;
}

$categories = mysqli_query($koneksi, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artikel</title>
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

    <!-- MAIN CONTAINER -->
    <div class="container">
        <div class="form-box">
            <h1>Edit Artikel</h1>
            <p>Perbarui artikel Anda di sini</p>

            <form action="update.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

                <div class="input-group">
                    <label for="judul">Judul Artikel</label>
                    <input type="text" id="judul" name="judul" value="<?php echo htmlspecialchars($data['judul']); ?>" placeholder="Masukkan judul artikel" required>
                </div>

                <div class="input-group">
                    <label for="kategori_id">Kategori</label>
                    <select id="kategori_id" name="kategori_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        if($categories && mysqli_num_rows($categories) > 0){
                            while($row = mysqli_fetch_assoc($categories)){
                                $selected = ($row['id'] == $data['kategori_id']) ? 'selected' : '';
                                echo "<option value='" . $row['id'] . "' " . $selected . ">" . htmlspecialchars($row['nama_kategori']) . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="input-group">
                    <label for="isi">Isi Artikel</label>
                    <textarea id="isi" name="isi" rows="10" placeholder="Tulis isi artikel..." required><?php echo htmlspecialchars($data['isi']); ?></textarea>
                </div>

                <div class="input-group">
                    <label for="gambar">Gambar Artikel</label>
                    <p style="font-size:12px; color:#9ca3af; margin-bottom:10px;">Gambar saat ini: <?php echo htmlspecialchars($data['gambar']); ?></p>
                    <input type="file" id="gambar" name="gambar" accept="image/*">
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="submit" class="btn">Update Artikel</button>
                    <a href="index.php" class="btn" style="background:linear-gradient(90deg, #6366f1, #8b5cf6);">Kembali</a>
                </div>

            </form>

        </div>
    </div>

</body>
</html>