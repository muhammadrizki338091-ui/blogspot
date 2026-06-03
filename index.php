<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: auth/login.php");
    exit;
}

header("Location: posts/index.php");
exit;

?>