<?php
include '../config/koneksi.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $judul = isset($_POST['judul']) ? trim($_POST['judul']) : '';
    $isi = isset($_POST['isi']) ? trim($_POST['isi']) : '';
    $kategori_id = isset($_POST['kategori_id']) && $_POST['kategori_id'] != '' ? (int)$_POST['kategori_id'] : 'NULL';
    $gambar = isset($_POST['gambar']) ? $_POST['gambar'] : '';

    if($id == 0 || empty($judul) || empty($isi)){
        die("❌ Error: Data tidak lengkap!");
    }

    $judul = mysqli_real_escape_string($koneksi, $judul);
    $isi = mysqli_real_escape_string($koneksi, $isi);

    // Cek jika ada gambar baru yang diupload
    if(!empty($_FILES['gambar']['name'])){
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "../uploads/" . $gambar);
        $query = "UPDATE posts SET judul = '$judul', isi = '$isi', gambar = '$gambar', kategori_id = $kategori_id WHERE id = $id";
    } else {
        $query = "UPDATE posts SET judul = '$judul', isi = '$isi', kategori_id = $kategori_id WHERE id = $id";
    }
    
    if(mysqli_query($koneksi, $query)){
        header("Location: index.php?success=1");
        exit;
    } else {
        die("❌ Error: " . mysqli_error($koneksi));
    }
} else {
    header("Location: index.php");
    exit;
}
?>