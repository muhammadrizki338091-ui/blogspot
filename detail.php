<?php

include 'config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi,"
SELECT * FROM posts
WHERE id='$id'
");

$data = mysqli_fetch_array($query);

?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $data['judul']; ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">

    <img src="uploads/<?php echo $data['gambar']; ?>"
    style="width:100%; border-radius:15px; margin-bottom:20px;">

    <h1><?php echo $data['judul']; ?></h1>

    <br>

    <p>
        <?php echo nl2br($data['isi']); ?>
    </p>

</div>

</body>
</html>