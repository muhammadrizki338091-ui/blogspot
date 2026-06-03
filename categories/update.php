<?php
include '../config/koneksi.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = mysqli_real_escape_string($koneksi, $_POST['id']);
    $nama_kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);

    $query = "UPDATE categories SET nama_kategori = '$nama_kategori' WHERE id = $id";
    
    if(mysqli_query($koneksi, $query)){
        header("Location: index.php?success=1");
        exit;
    } else {
        die("Error: " . mysqli_error($koneksi));
    }
} else {
    header("Location: index.php");
    exit;
}
?>