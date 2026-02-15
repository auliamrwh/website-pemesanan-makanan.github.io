<?php
require 'db.php';
session_start();

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $cek = $conn->query("SELECT * FROM pelanggan WHERE email='$email'");

    if ($cek->num_rows > 0) {
        $data = $cek->fetch_assoc();

        if (password_verify($pass, $data['password'])) {
            $_SESSION['pelanggan'] = $data;
            echo "<script>alert('Login berhasil!'); window.location='index.php';</script>";
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Pelanggan</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #eef3ef;
        }

        .container {
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            background: #ffffff;
            padding: 35px 40px;
            border-radius: 12px;
            width: 360px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .login-box h2 {
            margin-bottom: 22px;
            font-size: 22px;
            color: #2f4f4f;
        }

        .login-box input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #cfd8cf;
            font-size: 14px;
            outline: none;
        }

        .login-box input:focus {
            border-color: #7fbf9b;
        }

        .login-box button {
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            border: none;
            border-radius: 8px;
            background-color: #7fbf9b;
            color: #ffffff;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-box button:hover {
            background-color: #6aad89;
        }

        .signup {
            margin-top: 15px;
            font-size: 14px;
            color: #555;
        }

        .signup a {
            text-decoration: none;
            color: #6aad89;
            font-weight: bold;
        }

        .signup a:hover {
            text-decoration: underline;
        }

        .alert {
            background: #fdecea;
            color: #b71c1c;
            padding: 10px 12px;
            margin-bottom: 15px;
            border-left: 5px solid #f44336;
            border-radius: 6px;
            font-size: 14px;
            text-align: left;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="login-box">
        <h2>Login Pelanggan</h2>

        <?php if (isset($error)): ?>
            <div class="alert"><?= $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="email" placeholder="Email" autocomplete="off" required>
            <input type="password" name="password" placeholder="Password" autocomplete="new-password" required>
            <button type="submit" name="login">Login</button>
        </form>

        <div class="signup">
            Belum punya akun? <a href="register.php">Daftar</a>
        </div>
    </div>
</div>

</body>
</html>
