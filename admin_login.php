<?php
session_start();

/* LOGOUT */
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin_login.php");
    exit;
}

/* LOGIN ADMIN (DEMO AKADEMIK) */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['user']);
    $pass = trim($_POST['pass']);

    // Kredensial sederhana untuk kebutuhan UAS
    if ($user === 'admin' && $pass === 'admin') {
        $_SESSION['is_admin'] = true;
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $err = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>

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

/* CARD */
.login-box {
    width: 360px;
    background: #ffffff;
    padding: 32px;
    border-radius: 18px;
    box-shadow: 0 18px 35px rgba(0,0,0,0.1);
    text-align: center;
}

.login-box h2 {
    margin-bottom: 22px;
    color: #2e7d5b;
}

/* FORM */
.form-group {
    text-align: left;
    margin-bottom: 14px;
}

label {
    font-size: 14px;
    color: #555;
}

input {
    width: 100%;
    padding: 10px 12px;
    margin-top: 6px;
    border-radius: 10px;
    border: 1px solid #cfd8dc;
    font-size: 14px;
}

input:focus {
    outline: none;
    border-color: #4caf8f;
}

/* BUTTON */
.button-group {
    margin-top: 18px;
    display: flex;
    flex-direction: column;
    gap: 10px; /* INI YANG BIKIN TIDAK NUMPUK */
}

.btn {
    width: 100%;
    padding: 12px;
    border-radius: 20px;
    border: none;
    font-weight: bold;
    font-size: 15px;
    cursor: pointer;
    text-decoration: none;
    transition: .3s;
}

/* PRIMARY */
.btn.primary {
    background: linear-gradient(135deg, #4caf8f, #2e7d5b);
    color: white;
}

.btn.primary:hover {
    box-shadow: 0 6px 15px rgba(76,175,143,.4);
    transform: translateY(-2px);
}

/* SECONDARY */
.btn.secondary {
    background: #e6e6e6;
    color: #333;
}

.btn.secondary:hover {
    background: #d9d9d9;
}

/* ERROR */
.error {
    background: #fdecea;
    color: #c62828;
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 14px;
    font-size: 14px;
}
</style>
</head>

<body>

<div class="login-box">
    <h2>Login Admin</h2>

    <?php if (!empty($err)): ?>
        <div class="error"><?= htmlspecialchars($err); ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="user" placeholder="Masukkan username" autocomplete="off" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="pass" placeholder="Masukkan password" autocomplete="new-password" required>
        </div>

        <div class="button-group">
            <button class="btn primary" type="submit">Login</button>
            <a href="index.php" class="btn secondary">Kembali ke Home</a>
        </div>
    </form>
</div>

</body>
</html>
