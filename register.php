<?php
require 'db.php';

if (isset($_POST['register'])) {
    $nama  = $_POST['nama'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO pelanggan (nama, email, password)
                  VALUES ('$nama', '$email', '$pass')");

    echo "<script>alert('Akun berhasil dibuat, silakan login!'); window.location='login.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Pelanggan</title>

<style>
* {
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    margin: 0;
    height: 100vh;
    background: linear-gradient(135deg, #eef7f2, #f7fbf9);
    display: flex;
    justify-content: center;
    align-items: center;
}

.register-container {
    width: 360px;
    background: #ffffff;
    padding: 35px 40px;
    border-radius: 16px;
    box-shadow: 0 18px 35px rgba(0,0,0,0.12);
    text-align: center;
}

.register-container h2 {
    margin-bottom: 20px;
    color: #2e7d5b;
}

.register-container p {
    font-size: 14px;
    color: #666;
    margin-bottom: 20px;
}

.register-container input {
    width: 100%;
    padding: 12px;
    margin-bottom: 14px;
    border-radius: 10px;
    border: 1px solid #cfd8dc;
    font-size: 14px;
}

.register-container input:focus {
    outline: none;
    border-color: #4caf8f;
}

.register-container button {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(135deg, #4caf8f, #2e7d5b);
    color: white;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.register-container button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(76,175,143,.4);
}

.links {
    margin-top: 16px;
    font-size: 14px;
}

.links a {
    text-decoration: none;
    color: #2e7d5b;
    font-weight: bold;
    display: block;
    margin-top: 6px;
}

.back {
    color: #888;
    font-weight: normal;
    font-size: 13px;
}
</style>
</head>

<body>

<div class="register-container">
    <h2>Daftar Akun</h2>
    <p>Buat akun untuk mulai memesan makanan</p>

    <form method="post">
        <input type="text" name="nama" placeholder="Nama Lengkap"  autocomplete="off" required>
        <input type="email" name="email" placeholder="Email"  autocomplete="off" required>
        <input type="password" name="password" placeholder="Password" autocomplete="new-password" required>

        <button type="submit" name="register">Daftar</button>
    </form>

    <div class="links">
        <a href="login.php">Sudah punya akun? Login</a>
        <a href="index.php" class="back">← Kembali ke Beranda</a>
    </div>
</div>

</body>
</html>
