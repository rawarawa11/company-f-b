<?php
session_start();
include "../config/db.php"; // koneksi database

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Proses submit form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];

    // Upload gambar jika ada
    $image = $_FILES['image']['name'];
    $target_dir = "../assets/img/uploads/";
    $target_file = $target_dir . basename($image);
    $uploadOk = 1;

    if ($image) {
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $uploadOk = 1;
            } else {
                $error = "Gagal mengunggah gambar.";
                $uploadOk = 0;
            }
        } else {
            $error = "File bukan gambar.";
            $uploadOk = 0;
        }
    }

    if ($uploadOk) {
        $sql = "INSERT INTO articles (title, content, image) VALUES ('$title', '$content', '$image')";
        if ($conn->query($sql)) {
            // Redirect ke halaman manage_articles setelah sukses
            header("Location: manage_articles.php?success=Artikel berhasil ditambahkan!");
            exit;
        } else {
            $error = "Gagal menambahkan artikel: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Artikel - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card-form { max-width: 700px; margin: auto; margin-top: 50px; border-radius: 15px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .img-preview { width: 100%; max-height: 300px; object-fit: cover; border-radius: 10px; margin-bottom: 15px; display: none; }
    </style>
</head>
<body>

<div class="card card-form bg-white">
    <h3 class="mb-4 text-center fw-bold">Tambah Artikel Baru</h3>

    <?php if (!empty($error)) : ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="title" class="form-label">Judul Artikel</label>
            <input type="text" name="title" id="title" class="form-control form-control-lg" required>
        </div>

        <div class="mb-3">
            <label for="content" class="form-label">Konten Artikel</label>
            <textarea name="content" id="content" class="form-control" rows="8" required></textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Gambar Artikel</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*" onchange="previewImage(event)">
            <img id="preview" class="img-preview" alt="Preview Gambar">
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-warning btn-lg px-5">Upload Artikel</button>
            <a href="manage_articles.php" class="btn btn-secondary btn-lg px-4">Batal</a>
        </div>
    </form>
</div>

<script>
function previewImage(event){
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('preview');
        output.src = reader.result;
        output.style.display = 'block';
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
