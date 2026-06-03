<?php
include '../config/koneksi.php';

$data = mysqli_query($koneksi, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori</title>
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
        <div class="content-wrapper">
            <h1>Data Kategori</h1>
            <p style="color:#9ca3af; margin-bottom:30px;">Kelola semua kategori blog Anda</p>

            <a href="create.php" class="btn" style="margin-bottom:30px;">+ Tambah Kategori Baru</a>

            <table class="table-list">
                <thead>
                    <tr>
                        <th style="width: 10%;">No</th>
                        <th style="width: 60%;">Nama Kategori</th>
                        <th style="width: 30%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while($row = mysqli_fetch_assoc($data)){
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                        <td>
                            <div class="table-actions">
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>
    </div>

</body>
</html>