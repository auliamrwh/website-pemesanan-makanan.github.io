<?php
session_start();
require 'db.php';

// Pastikan yang akses adalah admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: admin_login.php');
    exit;
}

// Pastikan request berasal dari POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id     = intval($_POST['id_pesanan'] ?? 0);
    $status = $_POST['status'] ?? 'Menunggu';

    if ($id > 0) {
        // Update status pakai prepared statement
        $stmt = $conn->prepare("UPDATE pesanan SET status = ? WHERE id_pesanan = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: admin_orders.php?view=" . $id);
    exit;
}

// Jika akses langsung tanpa POST
header("Location: admin_orders.php");
exit;
?>
