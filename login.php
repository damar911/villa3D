<?php
session_start();
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../24.12.3310_DimasDaluDamara_SI04/css/styles.css">
</head>
<body>
    <section class="py-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-md-4 offset-md-4 blur-card p-5 shadow rounded">
                    <div class="text-center">
                        <h6 class="text">Login</h6>
                    </div>
                    <form method="POST">
                        <div class="mb-3">
                            <lable class="text">Username</lable>
                            <input type="text" name="user_name" class="form-control">
                        </div>
                        <div class="mb-3">
                            <lable class="text">Password</lable>
                            <input type="password" name="password_user" class="form-control">
                        </div>
                        <div class="mb-3 text-end">
                            <a href="">Lupa Password?</a>
                        </div>
                        <button class="btn btn-primary w-100" name="login">Login</button>
                        <div class="pt-3 text-center">
                            <P>Belum Punya Akun?
                                <a href="register.php">Daftar</a>
                            </P>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</body>
</html>

<?php
if(isset($_POST['login'])){
    $user_name=$_POST['user_name'];
    $password=$_POST['password_user'];

    $sql = $koneksi->query("SELECT * FROM user WHERE user_name='$user_name' AND password_user='$password'");
    $cekuser = $sql->fetch_assoc();

    if(empty($cekuser)){
        echo "<script>alert('Gagal, akun tidak valid')</script>";
        echo "<script>location='login.php'</script>";
    }else {
        $_SESSION['id_user'] = $cekuser;
        $_SESSION['id_user'] = $cekuser['id_user'];
        echo "<script>alert('Berhasil, Selamat Datang')</script>";
        echo "<script>location='index.php'</script>";
    }
}
?>