<?php
include '../config/koneksi.php';

$id = $_GET['id'] ?? '';

if(!$id || !is_numeric($id)){
    header("Location: index.php");
    exit;
}

$query = "DELETE FROM posts WHERE id = " . (int)$id;

if(mysqli_query($koneksi, $query)){
    header("Location: index.php?success=1");
    exit;
} else {
    die("❌ Error: " . mysqli_error($koneksi));
}
?>