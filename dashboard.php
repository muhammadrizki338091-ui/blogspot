<?php

session_start();

if(!isset($_SESSION['login'])){

    header("location:auth/login.php");

}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Dashboard Blog</title>

    <link rel="stylesheet" href="assets/style.css">

</head>
<body>

<!-- NAVBAR -->

<nav class="navbar">
    <div class="navbar-container">
        <div class="navbar-brand">Simple Blog PHP</div>
        <ul class="navbar-menu">
            <li><a href="dashboard.php" class="navbar-link active">Home</a></li>
            <li><a href="categories/index.php" class="navbar-link">Kategori</a></li>
            <li><a href="posts/index.php" class="navbar-link">Artikel</a></li>
            <li><a href="auth/logout.php" class="navbar-link">Logout</a></li>
        </ul>
    </div>
</nav>

<!-- CONTENT -->

<div class="container">

    <div class="dashboard">

        <h1>
            Kelola Blog Anda
        </h1>

        <p>
            Tambahkan dan kelola artikel dan kategori blog modern Anda dengan mudah.
        </p>

        <!-- CARD KATEGORI -->

        <div class="card">

            <div class="card-header">
                📂 Kategori
            </div>

            <div class="card-body">

                <p>
                    Buat dan kelola semua kategori untuk mengorganisir artikel blog Anda.
                </p>

                <a href="categories/index.php" class="btn">
                    Kelola Kategori
                </a>

            </div>

        </div>

        <!-- CARD ARTIKEL -->

        <div class="card">

            <div class="card-header">
                📝 Artikel
            </div>

            <div class="card-body">

                <p>
                    Buat, edit, dan kelola semua artikel blog Anda di sini.
                </p>

                <a href="posts/index.php" class="btn">
                    Kelola Artikel
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>