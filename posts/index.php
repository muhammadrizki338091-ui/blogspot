<?php
include '../config/koneksi.php';


session_start();

if(!isset($_SESSION['login'])){
    header("location:../auth/login.php");
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Artikel</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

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

<div class="container">
    <div class="content-wrapper">
        <a href="create.php" class="btn">Tambah Artikel</a>
        <br><br>
        <table class="table-list">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

<?php

$no = 1;

$query = mysqli_query($koneksi,"
SELECT * FROM posts
");

while($data = mysqli_fetch_array($query)){

?>

                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $data['judul']; ?></td>
                    <td>
                        <div class="table-actions">
                            <a class="btn-edit" href="edit.php?id=<?php echo $data['id']; ?>">Edit</a>
                            <a class="btn-delete" href="delete.php?id=<?php echo $data['id']; ?>">Hapus</a>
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