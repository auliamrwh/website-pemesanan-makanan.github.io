<?php
session_start();
require 'db.php';

if (empty($_SESSION['is_admin'])) {
    header("Location: admin_login.php");
    exit;
}

$pesanan = null;
$details = null;

/* VIEW PESANAN */
if (isset($_GET['view'])) {
    $id = intval($_GET['view']);

    $stmt = $conn->prepare("
        SELECT p.*, pel.nama AS pelanggan
        FROM pesanan p
        JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan
        WHERE p.id_pesanan = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $pesanan = $stmt->get_result()->fetch_assoc();

    if ($pesanan) {
        $stmt2 = $conn->prepare("
            SELECT dp.*, m.nama AS menu
            FROM detail_pesanan dp
            JOIN menu m ON dp.id_menu = m.id_menu
            WHERE dp.id_pesanan = ?
        ");
        $stmt2->bind_param("i", $id);
        $stmt2->execute();
        $details = $stmt2->get_result();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin - Kelola Pesanan</title>

<style>
* {
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    margin: 0;
    background: #f6faf8;
    padding: 30px;
}

.container {
    max-width: 1100px;
    margin: auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 18px 35px rgba(0,0,0,0.08);
}

h2, h3, h4 {
    color: #2e7d5b;
    margin-top: 0;
}

.btn {
    background: linear-gradient(135deg, #4caf8f, #2e7d5b);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
    border: none;
    cursor: pointer;
    transition: .3s;
}

.btn:hover {
    box-shadow: 0 6px 15px rgba(76,175,143,.4);
    transform: translateY(-2px);
}

.btn.small {
    padding: 6px 12px;
    font-size: 13px;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th {
    background: #e9f5f0;
    padding: 12px;
    text-align: left;
    font-size: 14px;
}

td {
    padding: 12px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

tr:hover td {
    background: #f2f7f5;
}

/* CARD */
.card {
    background: #fdfefe;
    border-radius: 16px;
    padding: 22px;
    margin-top: 25px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.06);
}

.input {
    padding: 8px 12px;
    border-radius: 10px;
    border: 1px solid #ccc;
    min-width: 200px;
}

/* STATUS BADGE */
.status {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: bold;
    background: #e9f5f0;
    color: #2e7d5b;
}
</style>
</head>

<body>

<div class="container">
    <h2>Kelola Pesanan</h2>
    <p><a class="btn" href="admin_dashboard.php">← Kembali ke Dashboard</a></p>

    <h3>Daftar Pesanan</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Pelanggan</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $sql = "
            SELECT p.id_pesanan, p.tanggal, p.total, p.status, pel.nama
            FROM pesanan p
            JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan
            ORDER BY p.tanggal DESC
        ";
        $r = $conn->query($sql);

        while ($row = $r->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['id_pesanan']; ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= date("d M Y H:i", strtotime($row['tanggal'])); ?></td>
            <td>Rp <?= number_format($row['total'], 0, ',', '.'); ?></td>
            <td><span class="status"><?= $row['status']; ?></span></td>
            <td>
                <a class="btn small" href="?view=<?= $row['id_pesanan']; ?>">Detail</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

<?php if ($pesanan): ?>
    <div class="card">
        <h3>Detail Pesanan #<?= $pesanan['id_pesanan']; ?></h3>
        <p><strong>Pelanggan:</strong> <?= htmlspecialchars($pesanan['pelanggan']); ?></p>
        <p><strong>Alamat:</strong> <?= htmlspecialchars($pesanan['alamat_kirim']); ?></p>

        <table>
            <tr>
                <th>Menu</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
            <?php while ($d = $details->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($d['menu']); ?></td>
                <td><?= $d['jumlah']; ?></td>
                <td>Rp <?= number_format($d['subtotal'], 0, ',', '.'); ?></td>
            </tr>
            <?php endwhile; ?>
            <tr>
                <td colspan="2"><strong>Total</strong></td>
                <td><strong>Rp <?= number_format($pesanan['total'], 0, ',', '.'); ?></strong></td>
            </tr>
        </table>

        <h4>Ubah Status Pesanan</h4>
        <form method="post" action="update_status.php">
            <input type="hidden" name="id_pesanan" value="<?= $pesanan['id_pesanan']; ?>">
            <select name="status" class="input" required>
                <?php foreach (['Menunggu','Diproses','Siap','Selesai'] as $s): ?>
                    <option value="<?= $s ?>" <?= $pesanan['status']===$s?'selected':'' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn" type="submit">Update Status</button>
        </form>
    </div>

<?php elseif (isset($_GET['view'])): ?>
    <p style="color:#c62828;font-weight:bold;">Pesanan tidak ditemukan.</p>
<?php endif; ?>

</div>

</body>
</html>
