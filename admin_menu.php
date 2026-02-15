<?php
session_start();
require 'db.php';

if (empty($_SESSION['is_admin'])) {
    header("Location: admin_login.php");
    exit;
}

$err = '';

/* TAMBAH MENU */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $nama  = trim($_POST['nama']);
    $des   = trim($_POST['deskripsi']);
    $harga = floatval($_POST['harga']);
    $stok  = intval($_POST['stok']);
    $gambar = '';

    if (!empty($_FILES['gambar']['name'])) {
        $dir = "assets/images/";
        $file = time().'_'.basename($_FILES['gambar']['name']);
        $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        if (in_array($ext, ['jpg','jpeg','png','gif'])) {
            move_uploaded_file($_FILES['gambar']['tmp_name'], $dir.$file);
            $gambar = $file;
        } else {
            $err = "Format gambar harus JPG, PNG, atau GIF.";
        }
    }

    if ($err === '') {
        $stmt = $conn->prepare("
            INSERT INTO menu (nama, deskripsi, harga, stok, gambar)
            VALUES (?,?,?,?,?)
        ");
        $stmt->bind_param("ssdis", $nama, $des, $harga, $stok, $gambar);
        $stmt->execute();
        header("Location: admin_menu.php");
        exit;
    }
}

/* HAPUS MENU */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $img = $conn->query("SELECT gambar FROM menu WHERE id_menu=$id")->fetch_assoc();
    if (!empty($img['gambar']) && file_exists("assets/images/".$img['gambar'])) {
        unlink("assets/images/".$img['gambar']);
    }

    $conn->query("DELETE FROM menu WHERE id_menu=$id");
    header("Location: admin_menu.php");
    exit;
}

/* EDIT MENU */
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $rowq = $conn->query("SELECT * FROM menu WHERE id_menu=$id")->fetch_assoc();
}

/* UPDATE MENU */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id    = intval($_POST['id']);
    $nama  = trim($_POST['nama']);
    $des   = trim($_POST['deskripsi']);
    $harga = floatval($_POST['harga']);
    $stok  = intval($_POST['stok']);

    $old = $conn->query("SELECT gambar FROM menu WHERE id_menu=$id")->fetch_assoc();
    $gambar = $old['gambar'];

    if (!empty($_FILES['gambar']['name'])) {
        $dir = "assets/images/";
        $file = time().'_'.basename($_FILES['gambar']['name']);
        $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        if (in_array($ext, ['jpg','jpeg','png','gif'])) {
            move_uploaded_file($_FILES['gambar']['tmp_name'], $dir.$file);
            if (!empty($gambar) && file_exists($dir.$gambar)) {
                unlink($dir.$gambar);
            }
            $gambar = $file;
        } else {
            $err = "Format gambar tidak valid.";
        }
    }

    if ($err === '') {
        $stmt = $conn->prepare("
            UPDATE menu 
            SET nama=?, deskripsi=?, harga=?, stok=?, gambar=? 
            WHERE id_menu=?
        ");
        $stmt->bind_param("ssdisi", $nama, $des, $harga, $stok, $gambar, $id);
        $stmt->execute();
        header("Location: admin_menu.php");
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Admin - Kelola Menu</title>

<style>
* { box-sizing:border-box; font-family:'Segoe UI',sans-serif; }

body {
    margin:0;
    background:#f6faf8;
}

.container {
    width:90%;
    max-width:1100px;
    margin:30px auto;
    background:white;
    padding:30px;
    border-radius:18px;
    box-shadow:0 18px 35px rgba(0,0,0,.08);
}

h2 { text-align:center; color:#2e7d5b; }
h3 { color:#2e7d5b; margin-top:35px; }

.btn {
    background:linear-gradient(135deg,#4caf8f,#2e7d5b);
    color:white;
    padding:10px 16px;
    border-radius:20px;
    text-decoration:none;
    font-weight:bold;
    border:none;
    cursor:pointer;
}

.btn.small { padding:6px 12px; font-size:14px; }

.btn:hover {
    box-shadow:0 6px 15px rgba(76,175,143,.4);
}

.form-group { margin-bottom:12px; }
label { font-size:14px; color:#555; }
.input {
    width:100%;
    padding:10px;
    border-radius:10px;
    border:1px solid #ccc;
}

table {
    width:100%;
    margin-top:15px;
    border-collapse:collapse;
}

th {
    background:#e9f5f0;
    padding:12px;
}

td {
    padding:12px;
    border-bottom:1px solid #eee;
    text-align:center;
}

tr:hover td { background:#f2f7f5; }

.error {
    background:#fdecea;
    color:#c62828;
    padding:10px;
    border-radius:10px;
    margin:15px 0;
}
</style>
</head>

<body>

<div class="container">
<h2>Kelola Data Menu</h2>
<a class="btn" href="admin_dashboard.php">← Dashboard</a>

<?php if ($err): ?>
<div class="error"><?= $err ?></div>
<?php endif; ?>

<h3><?= isset($rowq) ? 'Edit Menu' : 'Tambah Menu' ?></h3>

<form method="post" enctype="multipart/form-data">
<?php if (isset($rowq)): ?>
<input type="hidden" name="id" value="<?= $rowq['id_menu'] ?>">
<?php endif; ?>

<div class="form-group">
<label>Nama Menu</label>
<input class="input" name="nama" required value="<?= $rowq['nama'] ?? '' ?>">
</div>

<div class="form-group">
<label>Deskripsi</label>
<textarea class="input" name="deskripsi"><?= $rowq['deskripsi'] ?? '' ?></textarea>
</div>

<div class="form-group">
<label>Harga</label>
<input class="input" type="number" name="harga" required value="<?= $rowq['harga'] ?? '' ?>">
</div>

<div class="form-group">
<label>Stok</label>
<input class="input" type="number" name="stok" required value="<?= $rowq['stok'] ?? '' ?>">
</div>

<div class="form-group">
<label>Gambar</label>
<input type="file" name="gambar">
<?php if (!empty($rowq['gambar'])): ?>
<br><img src="assets/images/<?= $rowq['gambar'] ?>" width="80">
<?php endif; ?>
</div>

<button class="btn" type="submit" name="<?= isset($rowq)?'update':'add' ?>">
<?= isset($rowq)?'Update':'Simpan' ?>
</button>
</form>

<h3>Daftar Menu</h3>
<table>
<tr>
<th>Nama</th><th>Harga</th><th>Stok</th><th>Gambar</th><th>Aksi</th>
</tr>
<?php
$res = $conn->query("SELECT * FROM menu ORDER BY nama");
while ($m = $res->fetch_assoc()):
?>
<tr>
<td><?= htmlspecialchars($m['nama']) ?></td>
<td>Rp <?= number_format($m['harga'],0,',','.') ?></td>
<td><?= $m['stok'] ?></td>
<td><img src="assets/images/<?= $m['gambar'] ?>" width="60"></td>
<td>
<a class="btn small" href="?edit=<?= $m['id_menu'] ?>">Edit</a>
<a class="btn small" href="?delete=<?= $m['id_menu'] ?>" onclick="return confirm('Hapus menu ini?')">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</table>

</div>
</body>
</html>
