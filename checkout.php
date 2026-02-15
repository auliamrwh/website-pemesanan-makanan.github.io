<?php
session_start();
require 'db.php';

/* JIKA BELUM LOGIN */
if (!isset($_SESSION['pelanggan'])) {
    header("Location: login.php");
    exit;
}

/* JIKA KERANJANG KOSONG */
if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

$id_pelanggan = $_SESSION['pelanggan']['id_pelanggan'] ?? null;

/* PROSES CHECKOUT */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama   = trim($_POST['nama']);
    $no_hp  = trim($_POST['no_hp']);
    $alamat = trim($_POST['alamat']);
    $metode = trim($_POST['metode']);

    if ($nama === '' || $no_hp === '' || $alamat === '' || $metode === '') {
        $error = "Semua data wajib diisi.";
    } else {

        /* UPDATE DATA PELANGGAN */
        $stmt = $conn->prepare("
            UPDATE pelanggan 
            SET nama=?, no_hp=?, alamat=? 
            WHERE id_pelanggan=?
        ");
        $stmt->bind_param("sssi", $nama, $no_hp, $alamat, $id_pelanggan);
        $stmt->execute();

        /* HITUNG TOTAL */
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['price'] * $item['qty'];
        }

        /* SIMPAN PESANAN */
        $status = "Menunggu";
        $stmt = $conn->prepare("
            INSERT INTO pesanan (id_pelanggan, total, status, alamat_kirim, metode_bayar)
            VALUES (?,?,?,?,?)
        ");
        $stmt->bind_param("idsss", $id_pelanggan, $total, $status, $alamat, $metode);
        $stmt->execute();
        $id_pesanan = $stmt->insert_id;

        /* DETAIL PESANAN */
        $detail = $conn->prepare("
            INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, subtotal)
            VALUES (?,?,?,?)
        ");

        foreach ($_SESSION['cart'] as $item) {
            $subtotal = $item['price'] * $item['qty'];
            $detail->bind_param("iiid", $id_pesanan, $item['id'], $item['qty'], $subtotal);
            $detail->execute();
        }

        unset($_SESSION['cart']);
        header("Location: confirm.php?id=$id_pesanan");
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Checkout - REHAUL FOOD</title>

<style>
* {
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    margin: 0;
    background: #f6faf8;
}

.container {
    max-width: 520px;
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

.form-group {
    margin-bottom: 15px;
}

label {
    font-size: 14px;
    color: #555;
}

.input {
    width: 100%;
    padding: 10px 12px;
    margin-top: 5px;
    border-radius: 10px;
    border: 1px solid #ccc;
}

textarea.input {
    resize: vertical;
    min-height: 80px;
}

.btn {
    display: inline-block;
    width: 100%;
    margin-top: 10px;
    padding: 12px;
    border-radius: 20px;
    border: none;
    background: linear-gradient(135deg, #4caf8f, #2e7d5b);
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: .3s;
}

.btn:hover {
    box-shadow: 0 6px 15px rgba(76,175,143,.4);
    transform: translateY(-2px);
}

.back {
    display: block;
    margin-top: 10px;
    text-align: center;
    text-decoration: none;
    color: #555;
    font-size: 14px;
}

.error {
    background: #fdecea;
    color: #c62828;
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 15px;
    text-align: center;
}
</style>
</head>

<body>

<div class="container">
    <h2>Checkout</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">

        <div class="form-group">
            <label>Nama</label>
            <input class="input" type="text" name="nama" required>
        </div>

        <div class="form-group">
            <label>No HP</label>
            <input class="input" type="text" name="no_hp" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea class="input" name="alamat" required></textarea>
        </div>

        <div class="form-group">
            <label>Metode Pembayaran</label>
            <select name="metode" class="input" required>
                <option value="">-- Pilih Metode --</option>
                <option value="COD">COD (Bayar di Tempat)</option>
                <option value="TRANSFER">Transfer Bank</option>
                <option value="QRIS">QRIS</option>
            </select>
        </div>

        <button class="btn" type="submit">Konfirmasi Pesanan</button>
        <a class="back" href="cart.php">← Kembali ke Keranjang</a>

    </form>
</div>

</body>
</html>
