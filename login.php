
<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "
        SELECT * FROM admin
        WHERE username='$username'
    ");

    $data = mysqli_fetch_assoc($query);

    if ($data && password_verify($password, $data['password'])) {

        $_SESSION['admin'] = $data['username'];

        echo "<script>
            alert('Login berhasil! Selamat datang Admin.');
            window.location='index.php';
        </script>";

    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login Admin - Scarlett Beauty Store</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-box {
            width: 350px;
            margin: 80px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        }

        .login-box h2 {
            text-align: center;
            color: #e75480;
        }

        .login-box input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            box-sizing: border-box;
            border: 1px solid #f7b6c9;
            border-radius: 8px;
        }

        .login-box button {
            width: 100%;
            padding: 12px;
            background: #e75480;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .pesan {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="login-box">

    <h2>SCARLETT BEAUTY STORE</h2>
    <p style="text-align:center;">Admin Login</p>

    <?php
    if (isset($pesan)) {
        echo "<p class='pesan'>$pesan</p>";
    }
    ?>

    <form method="POST">

        <input type="text" name="username"
               placeholder="Masukkan Username" required>

        <input type="password" name="password"
               placeholder="Masukkan Password" required>

        <button type="submit" name="login">
            Login
        </button>

    </form>

</div>

</body>
</html>
