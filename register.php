<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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
                        <h6 class="text">Register</h6>
                    </div>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="text">Masukkan Email</label>
                                <input type="email" name="email_user" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="text">Masukkan Username</label>
                                <input type="text" name="user_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="text">Password</label>
                                <input type="password" name="password_user" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="text">Masukkan Ulang Password</label>
                                <input type="password" name="password_confirm" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="text">No Telpon</label>
                                <input type="tel" name="no_user" class="form-control" required>
                            </div>
                            
                            
                            <button class="btn btn-primary w-100" type="submit" name="submit">Daftar</button>
                            <div class="mt-3 text-center">
                                <p>Sudah Punya Akun?
                                    <a href="login.php">Login</a>
                                </p>
                            </div>
                        </form>
                </div>
            </div>
        </div>
    </section>
</body>
</html>

<?php
if(isset($_POST['submit'])){
    $username = $_POST['user_name'];
    $password = $_POST['password_user'];
    $password_confirm = $_POST['password_confirm'];
    $notelpon = $_POST['no_user'];
    $email = $_POST['email_user'];

    if($password !== $password_confirm){
        echo "<script>alert('Password tidak cocok!')</script>";
        exit;
    }
    $query = "INSERT INTO user (user_name, password_user, no_user, email_user)
            VALUES ('$username', '$password', '$notelpon', '$email')";

    $insert = mysqli_query($koneksi, $query);

    if($insert){
        echo "<script>alert('Registrasi berhasil!')</script>";
        echo "<script>location='login.php'</script>";
    } else {
        echo "<script>alert('Registrasi gagal!')</script>";
    }
}
?>