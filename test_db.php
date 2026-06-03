<?php

include 'config/koneksi.php';

if($conn){
    echo "Koneksi database berhasil";
}else{
    echo "Koneksi gagal";
}

?>