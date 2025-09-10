<?php
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (username, email, password) VALUES ('$username','$email','$password')";
    if ($conn->query($sql)) {
        header("Location: login.php");
    } else {
        $error = "Gagal register. Email sudah dipakai.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register - PT Seblak Kuliner Abadi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style2.css">
</head>
<body>

  <div class="login-card">
    <div class="text-center mb-4">
      <img src="../assets/img/logo2.png" alt="Logo" width="80" class="mb-2">
      <h2>Register</h2>
      <p class="text-muted">Daftar untuk membuat akun</p>
    </div>
    
    <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-warning w-100">Register</button>
      <p class="mt-3 text-center">Sudah punya akun? <a href="login.php">Login</a></p>
    </form>
  </div>

</body>
</html>