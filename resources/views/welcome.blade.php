<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanaman Kebun</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background:#f5f7f6;
        }

        .hero{
            background: linear-gradient(rgba(34,139,34,.85), rgba(34,139,34,.85)),
                        url('https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=1600&q=80');
            background-size:cover;
            background-position:center;
            color:white;
            padding:120px 0;
        }

        .feature-card{
            transition:.3s;
            border:none;
            border-radius:15px;
        }

        .feature-card:hover{
            transform:translateY(-8px);
            box-shadow:0 10px 25px rgba(0,0,0,.2);
        }

        footer{
            background:#198754;
            color:white;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">

<div class="container">

<a class="navbar-brand fw-bold" href="#">
🌿 Tanaman Kebun
</a>

<button class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="#tentang">Tentang</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#fitur">Fitur</a>
</li>

<li class="nav-item">
<a href="{{ route('login') }}" class="btn btn-light text-success ms-3">
Login Admin
</a>
</li>

</ul>

</div>

</div>

</nav>

<!-- Hero -->
<section class="hero">

<div class="container text-center">

<h1 class="display-3 fw-bold">

🌿 Tanaman Kebun

</h1>

<p class="lead">

Sistem Informasi Pengelolaan Tanaman Berbasis Web

</p>

<p>

Kelola data tanaman dengan mudah, cepat, dan efisien.

</p>

<a href="{{ route('login') }}"
class="btn btn-warning btn-lg mt-3">

Masuk Sebagai Admin

</a>

</div>

</section>

<!-- Jenis Tanaman -->

<section id="fitur" class="container py-5">

<h2 class="text-center fw-bold mb-5">

Jenis Tanaman

</h2>

<div class="row">

<div class="col-md-3 mb-4">

<div class="card feature-card shadow">

<div class="card-body text-center">

<h1>🌺</h1>

<h4>Tanaman Hias</h4>

<p>
Mempercantik taman dan halaman rumah.
</p>

</div>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card feature-card shadow">

<div class="card-body text-center">

<h1>🥭</h1>

<h4>Tanaman Buah</h4>

<p>
Menghasilkan buah yang bermanfaat.
</p>

</div>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card feature-card shadow">

<div class="card-body text-center">

<h1>🥬</h1>

<h4>Tanaman Sayur</h4>

<p>
Sumber sayuran sehat untuk keluarga.
</p>

</div>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card feature-card shadow">

<div class="card-body text-center">

<h1>🌱</h1>

<h4>Tanaman Obat</h4>

<p>
Digunakan sebagai tanaman herbal.
</p>

</div>

</div>

</div>

</div>

</section>

<!-- Tentang -->

<section id="tentang" class="bg-white py-5">

<div class="container">

<div class="row align-items-center">

<div class="col-md-6">

<img src="{{ asset('logo/logo.png') }}"
class="img-fluid"
width="350">

</div>

<div class="col-md-6">

<h2 class="fw-bold text-success">

Tentang Sistem

</h2>

<p class="mt-3">

Tanaman Kebun merupakan aplikasi berbasis web
yang dibuat untuk membantu proses pengelolaan data
tanaman secara lebih efektif.

Melalui sistem ini admin dapat:

</p>

<ul>

<li>Menambah data tanaman</li>

<li>Mengubah data tanaman</li>

<li>Menghapus data tanaman</li>

<li>Mengunggah foto tanaman</li>

<li>Mencetak laporan PDF</li>

</ul>

</div>

</div>

</div>

</section>

<!-- Footer -->

<footer class="text-center p-4">

<h5>🌿 Tanaman Kebun</h5>

<p>

Sistem Informasi Pengelolaan Tanaman Berbasis Web

</p>

<hr>

<small>

© 2026 Tanaman Kebun | Dibuat oleh Apep

</small>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>