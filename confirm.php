<?php
require 'db.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

/* DATA PESANAN + PELANGGAN */
$stmt = $conn->prepare("
    SELECT p.*, pel.nama AS pelanggan
    FROM pesanan p
    JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan
    WHERE p.id_pesanan = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Pesanan tidak ditemukan.";
    exit;
}
$order = $result->fetch_assoc();

/* DETAIL PESANAN */
$stmt2 = $conn->prepare("
    SELECT dp.*, m.nama AS menu
    FROM detail_pesanan dp
    JOIN menu m ON dp.id_menu = m.id_menu
    WHERE dp.id_pesanan = ?
");
$stmt2->bind_param("i", $id);
$stmt2->execute();
$details = $stmt2->get_result();

$tanggal = date("d M Y H:i", strtotime($order['tanggal'] ?? date("Y-m-d H:i:s")));
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Konfirmasi Pesanan #<?= $order['id_pesanan']; ?></title>

<style>
* {
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    margin: 0;
    background: #f6faf8;
}

/* RECEIPT */
.receipt-box {
    max-width: 480px;
    margin: 40px auto;
    background: #ffffff;
    padding: 28px;
    border-radius: 18px;
    box-shadow: 0 18px 35px rgba(0,0,0,0.08);
}

.receipt-box h2 {
    text-align: center;
    color: #2e7d5b;
    margin-bottom: 5px;
}

.receipt-box .subtitle {
    text-align: center;
    font-size: 14px;
    color: #777;
    margin-bottom: 20px;
}

.info p {
    font-size: 14px;
    margin: 6px 0;
    color: #444;
}

/* TABLE */
table {
    width: 100%;
    margin-top: 15px;
    border-collapse: collapse;
    border-radius: 12px;
    overflow: hidden;
}

th {
    background: linear-gradient(135deg, #4caf8f, #2e7d5b);
    color: white;
    padding: 10px;
    font-size: 14px;
    text-align: left;
}

td {
    padding: 10px;
    font-size: 14px;
    border-bottom: 1px solid #eee;
}

tr:last-child td {
    border-bottom: none;
}

.total-row td {
    background: #e9f5f0;
    font-weight: bold;
}

/* BUTTON */
.btn-center {
    text-align: center;
    margin-top: 25px;
}

.btn {
    display: inline-block;
    padding: 10px 22px;
    border-radius: 20px;
    background: linear-gradient(135deg, #4caf8f, #2e7d5b);
    color: white;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.btn:hover {
    box-shadow: 0 6px 15px rgba(76,175,143,.4);
    transform: translateY(-2px);
}
</style>
</head>

<body>

<div class="receipt-box">

    <h2>Pesanan Berhasil</h2>
    <div class="subtitle">Terima kasih telah memesan di REHAUL FOOD </div>

    <div class="info">
        <p><strong>No. Pesanan:</strong> #<?= htmlspecialchars($order['id_pesanan']); ?></p>
        <p><strong>Nama:</strong> <?= htmlspecialchars($order['pelanggan']); ?></p>
        <p><strong>Tanggal:</strong> <?= $tanggal; ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($order['status']); ?></p>
    </div>

    <table>
        <tr>
            <th>Menu</th>
            <th style="width:70px; text-align:center;">Qty</th>
            <th style="text-align:right;">Subtotal</th>
        </tr>

        <?php while ($d = $details->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($d['menu']); ?></td>
            <td style="text-align:center;"><?= $d['jumlah']; ?></td>
            <td style="text-align:right;">Rp <?= number_format($d['subtotal'], 0, ',', '.'); ?></td>
        </tr>
        <?php endwhile; ?>

        <tr class="total-row">
            <td colspan="2">Total</td>
            <td style="text-align:right;">Rp <?= number_format($order['total'], 0, ',', '.'); ?></td>
        </tr>
    </table>

    <div class="btn-center">
        <a class="btn" href="index.php">Kembali ke Home</a>
    </div>

</div>

</body>
</html>
