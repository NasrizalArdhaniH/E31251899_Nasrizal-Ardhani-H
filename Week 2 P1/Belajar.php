<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Beranda | FC Barcelona </title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  background: linear-gradient(135deg, #004D98 40%, #A50044 100%);
  color: #fff;
  font-family: 'Poppins', sans-serif;
  height: 100vh;
  margin: 0;
  display: flex;
  flex-direction: column;
}

/* Navbar tetap di atas */
nav.navbar {
  flex-shrink: 0;
}

/* Card di tengah layar */
.main-content {
  flex-grow: 1;
  display: flex;
  align-items: center;
  justify-content: center;
}

.card {
  background: rgba(255, 255, 255, 0.95);
  border: none;
  border-radius: 15px;
  color: #000;
  padding: 35px;
  text-align: center;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
  width: 90%;
  max-width: 500px;
}

.btn-barca {
  background: #A50044;
  color: #fff;
  border: none;
  border-radius: 6px;
  padding: 10px 25px;
  font-weight: 600;
  transition: all 0.3s ease;
}
.btn-barca:hover {
  background: #004D98;
  transform: scale(1.05);
}

footer {
  text-align: center;
  color: #fff;
  padding: 10px;
  background: rgba(0, 0, 0, 0.25);
  font-size: 0.9rem;
  flex-shrink: 0;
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

<div class="main-content">
  <div class="card">
    <h2 class="mb-3" style="color:#A50044;">Selamat Datang</h2>
    <p>Manajemen Data Pemain FC Barcelona<br><small>Musim 2025 / 2026</small></p>
    <a href="form.php" class="btn btn-barca mt-3">Mulai</a>
  </div>
</div>

<footer>
  © 2026 FC Barcelona (ViscaBarcaViscaCatalunya)
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
