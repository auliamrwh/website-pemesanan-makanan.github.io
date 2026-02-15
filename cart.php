<?php
session_start();
require 'db.php';

/* UPDATE KERANJANG */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    if (isset($_POST['qty']) && is_array($_POST['qty'])) {
        foreach ($_POST['qty'] as $id => $qty) {
            $qty = intval($qty);
            if ($qty <= 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                if (isset($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id]['qty'] = $qty;
                }
            }
        }
    }
    header("Location: cart.php");
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Keranjang - REHAUL FOOD</title>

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
    width: 90%;
    max-width: 900px;
    margin: 40px auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.08);
}

h2 {
    text-align: center;
    color: #2e7d5b;
    margin-bottom: 25px;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 14px;
    overflow: hidden;
}

th, td {
    padding: 14px;
    text-align: center;
}

th {
    background: linear-gradient(135deg, #4caf8f, #2e7d5b);
    color: #ffffff;
    font-size: 15px;
}

tr:nth-child(even) {
    background: #f2f7f5;
}

tr:hover {
    background: #e9f5f0;
}

/* INPUT */
input[type="number"] {
    width: 65px;
    padding: 6px;
    border-radius: 8px;
    border: 1px solid #ccc;
    text-align: center;
}

/* BUTTON */
.btn {
    display: inline-block;
    background: linear-gradient(135deg, #4caf8f, #2e7d5b);
    color: white;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 20px;
    font-weight: bold;
    margin: 5px;
    border: none;
    cursor: pointer;
    transition: 0.3s;
}

.btn:hover {
    box-shadow: 0 6px 15px rgba(76,175,143,.4);
    transform: translateY(-2px);
}

/* EMPTY */
.empty {
    text-align: center;
    font-size: 16px;
    color: #666;
    padding: 30px;
}
</style>
</head>

<body>

<div class="container">
    <h2>Keranjang Belanja</h2>

<?php if (empty($_SESSION['cart'])): ?>

    <p class="empty">
        Keranjang masih kosong <br><br>
        <a class="btn" href="index.php">Kembali ke Menu</a>
    </p>

<?php else: ?>

<form method="post">
<table>
    <tr>
        <th>Menu</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
    </tr>

<?php
$total = 0;
foreach ($_SESSION['cart'] as $id => $item):
    $sub = $item['price'] * $item['qty'];
    $total += $sub;
?>
<tr>
    <td><?= htmlspecialchars($item['name']); ?></td>
    <td>Rp <?= number_format($item['price'], 0, ',', '.'); ?></td>
    <td>
        <input type="number" name="qty[<?= $id; ?>]" value="<?= $item['qty']; ?>" min="1">
    </td>
    <td>Rp <?= number_format($sub, 0, ',', '.'); ?></td>
</tr>
<?php endforeach; ?>

<tr style="background:#fff;">
    <td colspan="3"><strong>Total</strong></td>
    <td><strong>Rp <?= number_format($total, 0, ',', '.'); ?></strong></td>
</tr>

</table>

<div style="margin-top:25px; text-align:center;">
    <button class="btn" type="submit" name="update">Update</button>
    <a class="btn" href="checkout.php">Checkout</a>
    <a class="btn" href="index.php">Tambah Menu</a>
</div>

</form>
<?php endif; ?>

</div>

</body>
</html>
