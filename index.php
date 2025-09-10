<?php 
include 'layout/header.php'; 
include 'config/db.php'; // koneksi database

// Ambil semua artikel
$artikel_terbaru = [];
$result = $conn->query("SELECT id, title FROM articles ORDER BY created_at DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $artikel_terbaru[] = $row;
    }
}
?>


<!-- Layout Konten -->
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <aside class="col-md-3 sidebar">
        <section class="container my-5">
            <h5 class="fw-bold mb-4">Menu</h5>

            <!-- Dropdown Kumpulan Artikel -->
            <div class="mb-3">
                <a class="btn btn-warning w-100 text-start d-flex justify-content-between align-items-center" 
                  data-bs-toggle="collapse" href="#artikelDropdown" role="button" aria-expanded="false" aria-controls="artikelDropdown">
                    Kumpulan Artikel
                    <i class="bi bi-chevron-down"></i>
                </a>
                <div class="collapse mt-2" id="artikelDropdown">
                    <ul class="list-group list-group-flush">
                        <?php if(!empty($artikel_terbaru)): ?>
                            <?php foreach($artikel_terbaru as $artikel): ?>
                                <li class="list-group-item">
                                    <a href="artikel_detail.php?id=<?= $artikel['id']; ?>">
                                        <?= htmlspecialchars($artikel['title']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="list-group-item text-muted">Belum ada artikel</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <!-- Sidebar Event Gallery -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title text-center fw-bold">Event</h5>
                    <p class="text-muted text-center small">Galeri Klien Kami</p>
                    <div class="row g-2">
                        <div class="col-6"><a href="assets/img/event1.jpg" target="_blank"><img src="assets/img/event1.jpg" class="img-fluid rounded shadow-sm gallery-thumb" alt="Event 1"></a></div>
                        <div class="col-6"><a href="assets/img/event2.jpg" target="_blank"><img src="assets/img/event2.jpg" class="img-fluid rounded shadow-sm gallery-thumb" alt="Event 2"></a></div>
                        <div class="col-6"><a href="assets/img/event3.jpg" target="_blank"><img src="assets/img/event3.jpg" class="img-fluid rounded shadow-sm gallery-thumb" alt="Event 3"></a></div>
                        <div class="col-6"><a href="assets/img/event4.jpg" target="_blank"><img src="assets/img/event4.jpg" class="img-fluid rounded shadow-sm gallery-thumb" alt="Event 4"></a></div>
                    </div>
                </div>
            </div>

            <!-- Login / Signup -->
            <h5 class="mb-3 fw-bold">Login</h5>
            <div class="d-flex gap-2">
                <a href="auth/login.php" class="btn btn-warning btn-sm fw-semibold px-3 shadow-sm rounded-pill">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </a>
                <a href="auth/register.php" class="btn btn-outline-dark btn-sm fw-semibold px-3 shadow-sm rounded-pill">
                    <i class="bi bi-person-plus me-1"></i> Sign Up
                </a>
            </div>
        </section>
    </aside>

      <!-- Main Content -->
      <main class="col-md-9">

        <!-- Profile Singkat -->
        <section class="mb-5 p-4 bg-light rounded-4 shadow-sm">
          <h3 class="fw-bold mb-3">Sekilas Tentang PT Seblak Kuliner Abadi</h3>
          <p class="text-muted fs-6">
            PT Seblak Kuliner Abadi berdiri sejak 2020. Kami menyajikan seblak khas Sunda dengan inovasi modern, menjaga kualitas, higienis, dan kepuasan pelanggan.
          </p>
        </section>

        <!-- Visi & Misi -->
        <section class="mb-5 row g-4">
          <div class="col-md-6">
            <div class="p-4 shadow-sm rounded-4 bg-warning text-white h-100">
              <h5 class="fw-bold">Visi</h5>
              <p class="mb-0">Menghadirkan pengalaman kuliner seblak terbaik yang inovatif, higienis, dan digemari semua kalangan.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="p-4 shadow-sm rounded-4 bg-success text-white h-100">
              <h5 class="fw-bold">Misi</h5>
              <ul class="mb-0 ps-3">
                <li>✅ Menyajikan makanan berkualitas dengan cita rasa khas.</li>
                <li>✅ Memberikan pelayanan cepat, ramah, dan profesional.</li>
                <li>✅ Inovasi produk baru sesuai tren kuliner.</li>
                <li>✅ Menciptakan kepuasan pelanggan maksimal.</li>
              </ul>
            </div>
          </div>
        </section>

        <!-- Produk Kami -->
      <div class="container py-5" id="produk">
        <!-- Judul Section -->
        <div class="text-center mb-5">
          <h2 class="fw-bold">Produk & Jasa Kami</h2>
          <p class="text-muted">Lihat berbagai produk makanan dan layanan yang kami tawarkan</p>
        </div>

        <div class="row g-4">
          <!-- Produk 1 -->
          <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
              <img src="assets/img/produk1.jpg" class="card-img-top" alt="Seblak Original">
              <div class="card-body text-center">
                <h5 class="fw-bold">Seblak Original</h5>
                <p class="text-muted">Seblak khas Sunda dengan rasa pedas manis, menggunakan bahan segar dan rempah pilihan.</p>
              </div>
            </div>
          </div>

          <!-- Produk 2 -->
          <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
              <img src="assets/img/produk2.jpg" class="card-img-top" alt="Seblak Kerupuk">
              <div class="card-body text-center">
                <h5 class="fw-bold">Seblak Kerupuk</h5>
                <p class="text-muted">Kombinasi kerupuk renyah dengan kuah pedas yang gurih dan nikmat.</p>
              </div>
            </div>
          </div>

          <!-- Produk 3 -->
          <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
              <img src="assets/img/produk3.jpg" class="card-img-top" alt="Layanan Catering">
              <div class="card-body text-center">
                <h5 class="fw-bold">Layanan Catering</h5>
                <p class="text-muted">Kami menyediakan layanan catering untuk acara kantor, ulang tahun, dan berbagai event lainnya.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Daftar Klien -->
      <section class="mt-5 mb-5">
        <h3 class="fw-bold mb-3 text-center">Klien Kami</h3>
        <p class="text-center text-muted mb-4 fs-7">Beberapa perusahaan yang telah bekerja sama dengan PT Seblak Kuliner Abadi</p>
        
        <div class="row g-4 justify-content-center">
          <div class="col-6 col-md-3 col-lg-2 text-center">
            <img src="assets/img/klien1.jpg" class="img-fluid rounded shadow-sm mb-2 hover-shadow" style="max-height:70px;" alt="Klien 1">
            <p class="small text-muted mb-0">Catering Company</p>
          </div>

          <div class="col-6 col-md-3 col-lg-2 text-center">
            <img src="assets/img/klien2.jpg" class="img-fluid rounded shadow-sm mb-2 hover-shadow" style="max-height:70px;" alt="Klien 2">
            <p class="small text-muted mb-0">Cook Finder</p>
          </div>

          <div class="col-6 col-md-3 col-lg-2 text-center">
            <img src="assets/img/klien3.jpg" class="img-fluid rounded shadow-sm mb-2 hover-shadow" style="max-height:70px;" alt="Klien 3">
            <p class="small text-muted mb-0">PT KITCHUG</p>
          </div>

          <div class="col-6 col-md-3 col-lg-2 text-center">
            <img src="assets/img/klien4.jpg" class="img-fluid rounded shadow-sm mb-2 hover-shadow" style="max-height:70px;" alt="Klien 4">
            <p class="small text-muted mb-0">Catering Prasmanan Julia Silva</p>
          </div>
        </div>
      </section>

    </main>

      <!-- CSS Tambahan -->
      <style>
      .hover-scale:hover {
        transform: scale(1.05);
        transition: transform 0.3s ease;
      }
      .hover-shadow:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        transition: box-shadow 0.3s ease;
      }
      </style>


  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'layout/footer.php'; ?>
