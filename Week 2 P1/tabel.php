<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tabel Pemain | FC Barcelona </title>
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
    max-width: 700px;
    margin: 70px auto;
    padding: 25px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
  }
  h2 {
    color: #A50044;
    font-weight: 700;
  }
  .btn-barca {
    background: #A50044;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 8px 20px;
    font-weight: 600;
  }
  .btn-barca:hover { background: #004D98; }
  .btn-navy {
    background: #004D98;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 8px 20px;
    font-weight: 600;
  }
  .btn-navy:hover { background: #022d5c; }
  .pagination .page-link {
    color: #A50044;
    border: none;
  }
  .pagination .page-link:hover {
    background-color: #004D98;
    color: white;
  }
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
  <h2 class="text-center mb-4">Data Pemain FC Barcelona</h2>

  <?php if(isset($_SESSION['nama'])): ?>
  <table class="table table-bordered text-center align-middle">
    <thead style="background-color:#004D98;color:#fff;">
      <tr><th>No</th><th>Nama</th><th>Posisi</th><th>Negara</th></tr>
    </thead>
    <tbody>
      <tr>
        <td><?=htmlspecialchars($_SESSION['no'])?></td>
        <td><?=htmlspecialchars($_SESSION['nama'])?></td>
        <td><?=htmlspecialchars($_SESSION['posisi'])?></td>
        <td><?=htmlspecialchars($_SESSION['negara'])?></td>
      </tr>
    </tbody>
  </table>

  <div class="text-center">
    <a href="form.php" class="btn btn-navy me-2">Ubah</a>
    <a href="?hapus=1" class="btn btn-barca">Hapus</a>
  </div>

  <?php else: ?>
  <p class="text-center">Belum ada data pemain.<br>
  <a href="form.php" class="btn btn-barca mt-3">Tambah Data Pemain</a></p>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
if(isset($_GET['hapus'])){
  session_destroy();
  header("Location: tabel.php");
  exit;
}
?>
