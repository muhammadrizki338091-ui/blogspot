<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori</title>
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
            <h1>Tambah Kategori Baru</h1>
            <p>Buat kategori baru untuk mengorganisir artikel</p>

            <form action="insert.php" method="POST">

                <div class="input-group">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input type="text" id="nama_kategori" name="nama_kategori" placeholder="Masukkan nama kategori" required>
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="submit" class="btn">Simpan Kategori</button>
                    <a href="index.php" class="btn" style="background:linear-gradient(90deg, #6366f1, #8b5cf6);">Kembali</a>
                </div>

            </form>

        </div>
    </div>

</body>
</html>