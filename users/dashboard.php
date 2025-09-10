<?php
session_start();
include "../config/db.php"; // koneksi database
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil produk dari database (jika ada tabel products)
$products_result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard User - PT Seblak Kuliner Abadi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; }
header { background-color: #ff7043; color: #fff; padding: 15px 30px; }
header .user-info { display: flex; align-items: center; gap: 10px; }
header .user-info img { width: 40px; border-radius: 50%; }
footer { background-color: #17191bff; color: #fff; padding: 15px 30px; margin-top: 50px; }

.card-dashboard { border-radius: 15px; transition: transform 0.2s; }
.card-dashboard:hover { transform: translateY(-5px); }

.product-card { border-radius: 15px; overflow: hidden; transition: transform 0.2s, box-shadow 0.2s; background-color: #fff; }
.product-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
.product-card img { width: 100%; height: 180px; object-fit: cover; }
.product-card-body { padding: 15px; }
.product-card-body h6 { font-weight: 700; }
.product-card-footer { display: flex; justify-content: space-between; align-items: center; padding: 10px 15px; }
</style>
</head>
<body>

<!-- Header User -->
<header class="d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-3">
        <img src="../assets/img/logo2.png" alt="Logo" width="50">
        <h3 class="mb-0">Dashboard User</h3>
    </div>
    <div class="user-info">
        <span><?= $_SESSION['user']['username']; ?></span>
        <img src="../assets/img/gambar1.png" alt="Foto User">
        <a href="../auth/logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</header>

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Halo, <?= $_SESSION['user']['username']; ?>!</h2>
        <p class="text-muted">Lihat menu dan layanan yang bisa Anda pesan atau nikmati.</p>
    </div>

    <!-- Produk & Jasa -->
    <h4 class="fw-bold mb-3">Produk & Jasa Kami</h4>
    <div class="row g-4">
        <?php if ($products_result && $products_result->num_rows > 0): ?>
            <?php while($prod = $products_result->fetch_assoc()): ?>
            <div class="col-md-4">
                <div class="product-card">
                    <img src="../assets/img/products/<?= $prod['image'] ?? 'default.png'; ?>" alt="<?= htmlspecialchars($prod['name']); ?>">
                    <div class="product-card-body">
                        <h6><?= htmlspecialchars($prod['name']); ?></h6>
                        <p class="text-muted"><?= substr(strip_tags($prod['description']),0,80); ?>...</p>
                    </div>
                    <div class="product-card-footer">
                        <span class="text-primary fw-bold">Rp <?= number_format($prod['price'],0,',','.'); ?></span>
                        <a href="order.php?product_id=<?= $prod['id']; ?>" class="btn btn-warning btn-sm">Pesan</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center text-muted">Belum ada produk yang tersedia.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Footer User -->
<footer class="d-flex flex-column flex-md-row justify-content-between align-items-center">
    <div class="small text-center text-md-start mb-2 mb-md-0">
        &copy; <?= date('Y'); ?> PT Seblak Kuliner Abadi. All rights reserved.
    </div>
    <div class="small text-center text-md-end">
        Designed by <strong>Rawasiana Saira</strong>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
