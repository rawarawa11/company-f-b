<?php include 'layout/header.php'; ?>

<div class="container py-5">
  <!-- Judul -->
  <div class="text-center mb-5">
    <h2 class="fw-bold">Hubungi Kami</h2>
    <p class="text-muted">Silakan isi form atau hubungi kami melalui informasi berikut</p>
  </div>

  <div class="row g-4">
    <!-- Form Kontak -->
    <div class="col-md-6">
      <div class="card shadow border-0 p-4 h-100" style="transition: 0.3s; border-radius: 15px;">
        <div class="mb-3 text-center">
          <i class="bi bi-envelope-paper-fill fs-1 text-warning"></i>
          <h5 class="fw-bold mt-2">Kirim Pesan</h5>
        </div>
        <form>
          <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Pesan</label>
            <textarea class="form-control" rows="5" required></textarea>
          </div>
          <button type="submit" class="btn btn-warning w-100">Kirim</button>
        </form>
      </div>
    </div>

    <!-- Info Kontak -->
    <div class="col-md-6">
      <div class="card shadow border-0 p-4 h-100" style="transition: 0.3s; border-radius: 15px;">
        <div class="mb-3 text-center">
          <i class="bi bi-telephone-fill fs-1 text-warning"></i>
          <h5 class="fw-bold mt-2">Informasi Kontak</h5>
        </div>
        <p class="mb-3"><i class="bi bi-geo-alt-fill text-warning me-2"></i><strong>Alamat:</strong><br> Jl. Kuliner No. 10, Bandung, Jawa Barat</p>
        <p class="mb-3"><i class="bi bi-telephone-fill text-warning me-2"></i><strong>Telepon:</strong> +62 812 3456 7890</p>
        <p class="mb-3"><i class="bi bi-envelope-fill text-warning me-2"></i><strong>Email:</strong> info@seblakkulinerabadi.co.id</p>
        <p class="mb-0"><i class="bi bi-clock-fill text-warning me-2"></i><strong>Jam Operasional:</strong><br> Senin - Sabtu, 08:00 - 20:00 WIB</p>
      </div>
    </div>
  </div>
</div>

<?php include 'layout/footer.php'; ?>
