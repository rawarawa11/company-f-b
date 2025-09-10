<?php
session_start();
include "../config/db.php";

// pastikan admin login
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil jumlah pengguna
$total_users = 0;
$res_user = $conn->query("SELECT COUNT(*) as total FROM users");
if ($res_user) {
    $row = $res_user->fetch_assoc();
    $total_users = $row['total'];
}

// Ambil jumlah produk
$total_products = 0;
$res_prod = $conn->query("SELECT COUNT(*) as total FROM products");
if ($res_prod) {
    $row = $res_prod->fetch_assoc();
    $total_products = $row['total'];
}

// Ambil jumlah kontak
$total_messages = 0;
$res_msg = $conn->query("SELECT COUNT(*) as total FROM contacts");
if ($res_msg) {
    $row = $res_msg->fetch_assoc();
    $total_messages = $row['total'];
}

// Ambil jumlah artikel
$total_articles = 0;
$res_art = $conn->query("SELECT COUNT(*) as total FROM articles");
if ($res_art) {
    $row = $res_art->fetch_assoc();
    $total_articles = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PT Seblak Kuliner Abadi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        header { background-color: #ff7043; color: white; padding: 15px 30px; }
        header .user-info { display: flex; align-items: center; gap: 10px; }
        header .user-info img { width: 40px; border-radius: 50%; }
        footer { background-color: #101112ff; color: #fff; padding: 15px 30px; margin-top: 50px; }
        .card-dashboard { border-radius: 15px; transition: transform 0.2s; }
        .card-dashboard:hover { transform: translateY(-5px); }
    </style>
</head>
<body>

<!-- Header Admin -->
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

<!-- Konten Dashboard Admin -->
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Selamat Datang, <?= $_SESSION['user']['username']; ?>!</h2>
        <p class="text-muted">Kelola semua data perusahaan dengan mudah melalui panel ini.</p>
    </div>

    <div class="row g-4">
        <!-- Card Statistik Pengguna -->
        <div class="col-md-4">
            <div class="card card-dashboard shadow-sm p-4 text-center bg-white h-100 d-flex flex-column justify-content-between">
                <i class="bi bi-people-fill fs-1 text-warning mb-3"></i>
                <h5 class="fw-bold">Data Pengguna</h5>
                <h2 class="text-warning mb-2"><?= $total_users ?? 0; ?></h2>
                <p class="text-muted flex-grow-1">Kelola akun user dan admin perusahaan.</p>
                <a href="manage_users.php" class="btn btn-warning btn-sm mt-2">Kelola</a>
            </div>
        </div>

        <!-- Card Statistik Produk -->
        <div class="col-md-4">
            <div class="card card-dashboard shadow-sm p-4 text-center bg-white h-100 d-flex flex-column justify-content-between">
                <i class="bi bi-basket-fill fs-1 text-success mb-3"></i>
                <h5 class="fw-bold">Produk</h5>
                <h2 class="text-success mb-2"><?= $total_products ?? 0; ?></h2>
                <p class="text-muted flex-grow-1">Tambahkan, ubah, atau hapus produk kuliner perusahaan.</p>
                <a href="manage_produk.php" class="btn btn-success btn-sm mt-2">Kelola</a>
            </div>
        </div>

        <!-- Card Statistik Artikel -->
        <div class="col-md-4">
            <div class="card card-dashboard shadow-sm p-4 text-center bg-white h-100 d-flex flex-column justify-content-between">
                <i class="bi bi-file-earmark-text-fill fs-1 text-info mb-3"></i>
                <h5 class="fw-bold">Artikel</h5>
                <h2 class="text-info mb-2"><?= $total_articles; ?></h2>
                <p class="text-muted flex-grow-1">Jumlah artikel yang telah di-upload oleh admin.</p>
                <a href="manage_articles.php" class="btn btn-info btn-sm mt-2">Kelola</a>
            </div>
        </div>
        
        <!-- Card Statistik Kontak -->
        <div class="col-md-4">
            <div class="card card-dashboard shadow-sm p-4 text-center bg-white h-100 d-flex flex-column justify-content-between">
                <i class="bi bi-chat-left-text-fill fs-1 text-primary mb-3"></i>
                <h5 class="fw-bold">Kontak</h5>
                <h2 class="text-primary mb-2"><?= $total_messages ?? 0; ?></h2>
                <p class="text-muted flex-grow-1">Lihat dan balas pesan dari pengguna website.</p>
                <a href="manage_contacts.php" class="btn btn-primary btn-sm mt-2">Kelola</a>
            </div>
        </div>
    </div>
</div>

<!-- Footer Admin -->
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
