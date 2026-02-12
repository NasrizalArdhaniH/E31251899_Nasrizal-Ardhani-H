<?php
session_start();
if($_SERVER["REQUEST_METHOD"]=="POST"){
  $_SESSION['no']=$_POST['no'];
  $_SESSION['nama']=$_POST['nama'];
  $_SESSION['posisi']=$_POST['posisi'];
  $_SESSION['negara']=$_POST['negara'];
  header("Location: tabel.php");exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Pemain | FC Barcelona Style</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  background: linear-gradient(135deg, #004D98 40%, #A50044 100%);
  font-family: 'Poppins', sans-serif;
  color: #fff;
}
.card {
  background: rgba(255, 255, 255, 0.95);
  border: none;
  border-radius: 15px;
  color: #000;
  max-width: 500px;
  margin: 70px auto;
  padding: 25px;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
}
.btn-barca {
  background: #A50044;
  color: #fff;
  border: none;
  border-radius: 6px;
  padding: 10px 20px;
  font-weight: 600;
}
.btn-barca:hover { background: #004D98; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg" style="background-color:#004D98;">
  <div class="container-fluid">
    <a class="navbar-brand text-light fw-bold" href="#">FC Barcelona</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link text-light" href="belajar.php">Home</a></li>
        <li class="nav-item"><a class="nav-link text-light" href="form.php">Form</a></li>
        <li class="nav-item"><a class="nav-link text-light" href="tabel.php">Tabel</a></li>
        <li class="nav-item"><a class="nav-link disabled text-light-50" aria-disabled="true">Blaugrana</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="card">
  <h3 class="text-center mb-3" style="color:#A50044;">Form Data Pemain</h3>
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">No Punggung</label>
      <input type="number" name="no" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Nama Pemain</label>
      <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Posisi</label>
      <select name="posisi" class="form-select" required>
        <option value="">-- Pilih Posisi --</option>
        <option>Penjaga Gawang</option>
        <option>Bek</option>
        <option>Gelandang</option>
        <option>Penyerang</option>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Negara Asal</label>
      <input type="text" name="negara" class="form-control" required>
    </div>
    <div class="text-center">
      <button type="submit" class="btn btn-barca">Simpan</button>
      <a href="belajar.php" class="btn btn-secondary">Kembali</a>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
