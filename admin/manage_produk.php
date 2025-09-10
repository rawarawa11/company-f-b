<?php
session_start();
include "../config/db.php"; // koneksi database

// Pastikan admin login
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Hapus produk jika ada parameter delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $result = $conn->query("SELECT image FROM products WHERE id = $id");
    $row = $result->fetch_assoc();
    if ($row && $row['image']) {
        @unlink("../assets/img/products/" . $row['image']); // hapus file gambar
    }
    $conn->query("DELETE FROM products WHERE id = $id");
    header("Location: manage_produk.php");
    exit;
}

// Ambil semua produk dari database
$result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - Manage Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; }
header { background-color: #ff7043; color: white; padding: 15px 30px; }
header .user-info { display: flex; align-items: center; gap: 10px; }
header .user-info img { width: 40px; border-radius: 50%; }

/* Tabel modern */
.table-hover tbody tr:hover {
    background-color: #e8f5e9;
    transform: scale(1.01);
    transition: all 0.2s ease;
}
.table img {
    width: 80px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.btn-delete { background-color: #e53935; color: white; }
.btn-delete:hover { background-color: #d32f2f; }

.btn-edit { background-color: #fbc02d; color: white; }
.btn-edit:hover { background-color: #f9a825; }
</style>
</head>
<body>

<header class="d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-3">
        <img src="../assets/img/logo2.png" alt="Logo" width="50">
        <h3 class="mb-0">Dashboard Admin</h3>
    </div>
    <div class="user-info">
        <span><?= $_SESSION['user']['username']; ?></span>
        <img src="../assets/img/gambar1.png" alt="Foto Admin">
        <a href="../auth/logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</header>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Products</h2>
        <a href="form_produk.php" class="btn btn-success d-flex align-items-center gap-2">
            <i class="bi bi-plus-circle"></i> Tambah Produk
        </a>
    </div>

    <div class="table-responsive shadow-sm rounded-4 bg-white p-3">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark text-center">
                <tr>
                    <th>#</th>
                    <th>Nama Produk</th>
                    <th>Gambar</th>
                    <th>Deskripsi Singkat</th>
                    <th>Harga</th>
                    <th>Tanggal dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                <tr class="text-center">
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['name']); ?></td>
                    <td>
                        <?php if ($row['image']): ?>
                            <img src="../assets/img/products/<?= $row['image']; ?>" alt="<?= htmlspecialchars($row['name']); ?>">
                        <?php else: ?>
                            <img src="../assets/img/default.png" alt="No Image">
                        <?php endif; ?>
                    </td>
                    <td><?= substr(strip_tags($row['description']), 0, 60); ?>...</td>
                    <td>Rp <?= number_format($row['price'],0,',','.'); ?></td>
                    <td><?= date('d-m-Y H:i', strtotime($row['created_at'])); ?></td>
                    <td>
                        <a href="manage_products.php?delete=<?= $row['id']; ?>" class="btn btn-delete btn-sm mb-1" onclick="return confirm('Hapus produk ini?')">
                            <i class="bi bi-trash-fill"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada produk.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
