<?php

session_start();

include '../config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($koneksi,"
SELECT * FROM admin
WHERE username='$username'
AND password='$password'
");

$cek = mysqli_num_rows($query);

if($cek > 0){
    $_SESSION['login'] = true;
    header("Location: ../posts/index.php");
    exit;
}else{

    echo "
    <script>
        alert('Username atau password salah');
        window.location='login.php';
    </script>
    ";

}

?>