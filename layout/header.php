<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PT Seblak Kuliner Abadi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Header -->
<header class="d-flex align-items-center justify-content-between px-4 py-3 shadow-sm"
        style="background: linear-gradient(90deg, #ff7043, #ffb74d);">
  <!-- Logo + Nama Perusahaan -->
  <div class="d-flex align-items-center">
    <img src="assets/img/logo2.png" alt="Logo" width="80" class="me-3">
    <div>
      <h1 class="h4 mb-0 fw-bold text-white">PT Seblak Kuliner Abadi</h1>
    </div>
  </div>
</header>


<!-- Hero Section dengan Carousel -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <!-- Slide 1 -->
    <div class="carousel-item active">
      <img src="assets/img/hero1.jpg" class="d-block w-100" alt="Slide 1">
      <div class="carousel-caption d-none d-md-block">
        <h1>Selamat Datang di PT Seblak Kuliner Abadi</h1>
        <p>Kami Menyajikan Produk Terbaik Untuk Anda</p>
        <a href="products.php" class="btn btn-warning btn-lg mt-3">Lihat Produk</a>
      </div>
    </div>
    <!-- Slide 2 -->
    <div class="carousel-item">
      <img src="assets/img/hero2.jpg" class="d-block w-100" alt="Slide 2">
      <div class="carousel-caption d-none d-md-block">
        <h1>Produk Unggulan Kami</h1>
        <p>Kualitas terbaik, rasa istimewa</p>
        
      </div>
    </div>
    <!-- Slide 3 -->
    <div class="carousel-item">
      <img src="assets/img/hero3.jpg" class="d-block w-100" alt="Slide 3">
      <div class="carousel-caption d-none d-md-block">
        <h1>Bersama Kami</h1>
        <p>Kami selalu ada untuk Anda</p>
        
    </div>
  </div>

  <!-- Tombol navigasi -->
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- Menu Navigasi -->
<nav class="navbar navbar-expand-lg shadow-sm" style="background: linear-gradient(90deg, #ff7043, #ffb74d);">
  <div class="container">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" 
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav fw-bold">
        <li class="nav-item"><a class="nav-link text-white active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="profile.php">Profile</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="visiMisi.php">Visi & Misi</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="products.php">Produk Kami</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="contact.php">Kontak</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="about.php">About Us</a></li>
      </ul>
    </div>
  </div>
</nav>