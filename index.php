<?php
session_start();
if (!isset($_SESSION['pelanggan'])) {
    header("Location: login.php");
    exit;
}
require 'db.php';
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>REHAUL FOOD - Home</title>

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

/* HEADER */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 28px;
    background: linear-gradient(135deg, #4caf8f, #2e7d5b);
    color: white;
}

.header h1 {
    margin: 0;
    font-size: 24px;
    letter-spacing: 1px;
}

.header .actions a {
    text-decoration: none;
    margin-left: 10px;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: bold;
    color: white;
    background: rgba(255,255,255,0.2);
    transition: 0.3s;
}

.header .actions a:hover {
    background: rgba(255,255,255,0.35);
}

.logout {
    background: #ef5350 !important;
}

.logout:hover {
    background: #e53935 !important;
}

/* MENU GRID */
.menu-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 24px;
    padding: 30px;
}

/* CARD */
.card {
    background: white;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-6px);
}

.menu-img {
    width: 100%;
    height: 160px;
    object-fit: cover;
}

.card-content {
    padding: 18px;
    text-align: center;
}

.card-content h3 {
    margin: 8px 0;
    font-size: 18px;
}

.note {
    font-size: 13px;
    color: #666;
    margin-bottom: 10px;
}

.price {
    font-size: 16px;
    font-weight: bold;
    color: #2e7d5b;
}

/* BUTTON */
.card form {
    margin-top: 10px;
}

.card input[type="number"] {
    width: 70px;
    padding: 6px;
    border-radius: 8px;
    border: 1px solid #ccc;
    text-align: center;
}

.card button {
    margin-top: 10px;
    width: 100%;
    padding: 10px;
    border-radius: 12px;
    border: none;
    background: linear-gradient(135deg, #4caf8f, #2e7d5b);
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.card button:hover {
    box-shadow: 0 6px 15px rgba(76,175,143,.4);
}

/* FOOTER */
.footer {
    text-align: center;
    padding: 16px;
    color: #777;
    font-size: 14px;
}
</style>
</head>

<body>

<div class="header">
    <h1>REHAUL FOOD</h1>
    <div class="actions">
        <a href="cart.php">
             Keranjang
            (<?= isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0; ?>)
        </a>
        <a href="admin_login.php">Admin</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

<div class="menu-grid">
<?php
$res = $conn->query("SELECT * FROM menu ORDER BY nama");
while ($row = $res->fetch_assoc()):
?>
    <div class="card">
        <img class="menu-img" src="assets/images/<?= htmlspecialchars($row['gambar']); ?>" alt="Menu">
        <div class="card-content">
            <h3><?= htmlspecialchars($row['nama']); ?></h3>
            <p class="note"><?= htmlspecialchars(substr($row['deskripsi'], 0, 80)); ?>...</p>
            <p class="price">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>

            <form method="post" action="add_to_cart.php">
                <input type="hidden" name="id_menu" value="<?= $row['id_menu']; ?>">
                <input type="number" name="qty" value="1" min="1">
                <button type="submit">Tambah ke Keranjang</button>
            </form>
        </div>
    </div>
<?php endwhile; ?>
</div>

<div class="footer">
     <?= date('Y'); ?> REHAUL FOOD
</div>

</body>
</html>
