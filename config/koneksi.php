<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "blog_db"
);

if(!$koneksi){
    die("Koneksi gagal");
}

?>