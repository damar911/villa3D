<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>welcome</title>
    <link rel="stylesheet" href="../css/style_welcome.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="blur-card p-5 shadow rounded">
    <?php
    session_start();
    if(isset($_SESSION['username_admin'])){ ?>
    <h2 align="center">Control panel</h2>
    <p align="center">Selamat Datang
    "<?php echo $_SESSION['username_admin']; ?> ".Klik <a href="logout.php"> disini</a>Untuk logout.
    </p> <?php
    echo "<p align=center> Berikut ini adalah menu navigasi anda</p>";
    echo "<p align=center><a href='halamanvilla.php'> Menu Villa </a></p>";

    }else { ?>
    <h2>Maaf ...</h2>
    <p>Anda tidak berhak mengakses halaman ini. Silahkan <a href= "login_admin.php">login</a> Terlebih dahulu. </p> <?php
    } 
    ?>
    </div>
</div>
    </body>
</html>