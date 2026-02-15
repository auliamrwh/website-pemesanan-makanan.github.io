<?php
session_start();
require 'db.php';

/* CEK LOGIN ADMIN */
if (empty($_SESSION['is_admin'])) {
    header("Location: admin_login.php");
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Admin Dashboard</title>

<style>
* {
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    margin: 0;
    background: #f6faf8;
    color: #333;
}

.container {
    max-width: 1000px;
    margin: 30px auto;
    padding: 0 20px;
}

/* HEADER */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(135deg, #4caf8f, #2e7d5b);
    color: white;
    padding: 18px 24px;
    border-radius: 18px;
}

.header h1 {
    margin: 0;
    font-size: 24px;
}

.header a {
    text-decoration: none;
    padding: 10px 18px;
    background: rgba(255,255,255,0.2);
    color: white;
    border-radius: 20px;
    font-weight: bold;
    transition: .3s;
}

.header a:hover {
    background: rgba(255,255,255,0.35);
}

/* CARD */
.card {
    background: white;
    padding: 24px;
    border-radius: 18px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.08);
    margin-top: 24px;
}

.card h2 {
    margin-top: 0;
    color: #2e7d5b;
}

/* NAV BUTTON */
.nav-buttons {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
}

.btn {
    display: inline-block;
    padding: 12px 20px;
    border-radius: 20px;
    background: linear-gradient(135deg, #4caf8f, #2e7d5b);
    color: white;
    text-decoration: none;
    font-weight: bold;
    transition: .3s;
}

.btn:hover {
    box-shadow: 0 6px 15px rgba(76,175,143,.4);
    transform: translateY(-2px);
}

/* SUMMARY */
.summary-box {
    display: flex;
    gap: 20px;
    margin-top: 20px;
    flex-wrap: wrap;
}

.summary-item {
    flex: 1;
    min-width: 220px;
    background: #f2f7f5;
    border-radius: 16px;
    padding: 22px;
    text-align: center;
}

.summary-item h3 {
    margin: 0;
    font-size: 18px;
    color: #2e7d5b;
}

.summary-item p {
    font-size: 36px;
    font-weight: bold;
    margin-top: 10px;
    color: #333;
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Admin Dashboard</h1>
        <a href="admin_login.php?logout=1">Logout</a>
    </div>

    <div class="card">
        <h2>Menu Navigasi</h2>
        <div class="nav-buttons">
            <a class="btn" href="admin_menu.php">Kelola Menu</a>
            <a class="btn" href="admin_orders.php">Kelola Pesanan</a>
        </div>
    </div>

    <div class="card">
        <h2>Ringkasan Data</h2>

        <?php
        $tm = $conn->query("SELECT COUNT(*) AS total FROM menu")
                   ->fetch_assoc()['total'];

        $tp = $conn->query("SELECT COUNT(*) AS total FROM pesanan")
                   ->fetch_assoc()['total'];
        ?>

        <div class="summary-box">
            <div class="summary-item">
                <h3>Total Menu</h3>
                <p><?= $tm ?></p>
            </div>

            <div class="summary-item">
                <h3>Total Pesanan</h3>
                <p><?= $tp ?></p>
            </div>
        </div>
    </div>

</div>

</body>
</html>
