<?php
session_start();
require 'db.php';

// Validasi input
$id_menu = filter_input(INPUT_POST, 'id_menu', FILTER_VALIDATE_INT);
$qty     = filter_input(INPUT_POST, 'qty', FILTER_VALIDATE_INT);

if (!$id_menu || !$qty || $qty <= 0) {
    header("Location: index.php");
    exit;
}

// Ambil data menu
$stmt = $conn->prepare("SELECT id_menu, nama, harga FROM menu WHERE id_menu = ?");
$stmt->bind_param("i", $id_menu);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    header("Location: index.php");
    exit;
}

$item = $res->fetch_assoc();

// Inisialisasi cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Masukkan ke cart
if (isset($_SESSION['cart'][$id_menu])) {
    $_SESSION['cart'][$id_menu]['qty'] += $qty;
} else {
    $_SESSION['cart'][$id_menu] = [
        'id'    => $item['id_menu'],
        'name'  => $item['nama'],
        'price' => $item['harga'],
        'qty'   => $qty
    ];
}

header("Location: cart.php");
exit;
?>
