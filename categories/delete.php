<?php
include '../config/koneksi.php';

$id = $_GET['id'] ?? '';

if(!$id){
    header("Location: index.php");
    exit;
}

$query = "DELETE FROM categories WHERE id = $id";

if(mysqli_query($koneksi, $query)){
    header("Location: index.php?success=Kategori berhasil dihapus");
    exit;
} else {
    die("Error: " . mysqli_error($koneksi));
}
?>