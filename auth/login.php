<?php
session_start();

if(isset($_SESSION['login'])){
    header("Location: ../posts/index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>

    <link rel="stylesheet" href="../assets/style.css">

    <style>

    body{
        display:flex;
        justify-content:center;
        align-items:center;
        height:100vh;
    }

    .login-box{
        width:400px;
        background:#1e293b;
        padding:40px;
        border-radius:15px;
    }

    .login-box h1{
        text-align:center;
        margin-bottom:25px;
    }

    .login-box input{
        width:100%;
        padding:12px;
        margin-bottom:15px;
        border:none;
        border-radius:8px;
    }

    .btn{
        width:100%;
        border:none;
        cursor:pointer;
    }

    </style>

</head>
<body>

<div class="login-box">

    <h1>Admin Login</h1>

    <form action="proses_login.php" method="POST">

        <input type="text"
        name="username"
        placeholder="Username">

        <input type="password"
        name="password"
        placeholder="Password">

        <button class="btn">
            Login
        </button>

    </form>

</div>

</body>
</html> 