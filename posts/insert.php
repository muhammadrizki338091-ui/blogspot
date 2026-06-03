<?php

include '../config/koneksi.php';

$judul = $_POST['judul'];
$isi = $_POST['isi'];
$kategori = $_POST['kategori_id'];

$gambar = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

move_uploaded_file($tmp,"../uploads/".$gambar);

mysqli_query($koneksi,"
INSERT INTO posts(judul,isi,gambar,kategori_id)
VALUES('$judul','$isi','$gambar','$kategori')
");

header("location:index.php");

?>