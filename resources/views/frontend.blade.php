<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tanaman Kebun</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>

        body{
            background:#f4f7f6;
            font-family:Arial, Helvetica, sans-serif;
        }

        .hero{
            background:linear-gradient(135deg,#198754,#43a047);
            color:white;
            padding:90px 0;
        }

        .hero h1{
            font-weight:bold;
        }

        .stat-card{
            border:none;
            border-radius:15px;
            transition:.3s;
        }

        .stat-card:hover{
            transform:translateY(-5px);
            box-shadow:0 10px 25px rgba(0,0,0,.15);
        }

        .card{
            border:none;
            border-radius:15px;
            transition:.3s;
        }

        .card:hover{
            transform:translateY(-8px);
            box-shadow:0 15px 30px rgba(0,0,0,.2);
        }

        .card img{
            border-radius:15px 15px 0 0;
        }

        footer{
            background:#198754;
            color:white;
        }

        .btn{
            transition:.3s;
        }

        .btn:hover{
            transform:scale(1.05);
        }

    </style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">

<div class="container">

<a class="navbar-brand fw-bold" href="#">

<img src="{{ asset('logo/logo.png') }}" width="40">

Tanaman Kebun

</a>

<div class="ms-auto">

<a href="{{ route('login') }}" class="btn btn-light">

<i class="bi bi-box-arrow-in-right"></i>

Login Admin

</a>

</div>

</div>

</nav>

<!-- HERO -->

<section class="hero">

<div class="container text-center">

<img src="{{ asset('logo/logo.png') }}" width="120" class="mb-3">

<h1 class="display-4 fw-bold">

Sistem Informasi Tanaman Kebun

</h1>

<p class="lead">

Kelola data tanaman secara mudah, cepat, dan efisien.

</p>

<a href="#tanaman" class="btn btn-warning btn-lg">

Lihat Tanaman

</a>

</div>

</section>
<!-- STATISTIK -->

<section class="container py-5">

<div class="row text-center">

<div class="col-md-3 mb-3">

<div class="card stat-card shadow">

<div class="card-body">

<h1>🌿</h1>

<h2 class="text-success">{{ $total }}</h2>

<p>Total Tanaman</p>

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card stat-card shadow">

<div class="card-body">

<h1>🌺</h1>

<h2 class="text-success">{{ $hias }}</h2>

<p>Tanaman Hias</p>

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card stat-card shadow">

<div class="card-body">

<h1>🥭</h1>

<h2 class="text-success">{{ $buah }}</h2>

<p>Tanaman Buah</p>

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card stat-card shadow">

<div class="card-body">

<h1>🌱</h1>

<h2 class="text-success">{{ $obat }}</h2>

<p>Tanaman Obat</p>

</div>

</div>

</div>

</div>

</section>

<!-- FITUR -->

<section class="container py-5">

<div class="row text-center">

<div class="col-md-3">

<div class="card shadow p-3">

<h1>🌺</h1>

<h5>Tanaman Hias</h5>

</div>

</div>

<div class="col-md-3">

<div class="card shadow p-3">

<h1>🥭</h1>

<h5>Tanaman Buah</h5>

</div>

</div>

<div class="col-md-3">

<div class="card shadow p-3">

<h1>🥬</h1>

<h5>Tanaman Sayur</h5>

</div>

</div>

<div class="col-md-3">

<div class="card shadow p-3">

<h1>🌱</h1>

<h5>Tanaman Obat</h5>

</div>

</div>

</div>

</section>

<!-- DATA TANAMAN -->

<section id="tanaman" class="container pb-5">

<h2 class="text-center fw-bold text-success mb-5">

🌿 Koleksi Tanaman

</h2>

<div class="row">

@foreach($tanamans as $tanaman)

<div class="col-lg-4 col-md-6 mb-4">

<div class="card shadow h-100">

<img src="{{ asset('gambar/'.$tanaman->gambar) }}"
class="card-img-top"
height="250"
style="object-fit:cover;">

<div class="card-body">

<h4 class="fw-bold">

{{ $tanaman->nama_tanaman }}

</h4>

<p>

<span class="badge bg-success">

{{ $tanaman->jenis }}

</span>

</p>

<p>

<b>Umur :</b>

{{ $tanaman->umur }} Tahun

</p>

<p>

<b>Lokasi :</b>

{{ $tanaman->lokasi_penanaman }}

</p>

<p>

<b>Perawatan :</b>

{{ $tanaman->jenis_perawatan }}

</p>
<a href="{{ route('tanaman.detail', $tanaman->id) }}"
   class="btn btn-success w-100 mt-3">
    Lihat Detail
</a>

</div>

</div>

</div>

@endforeach

</div>

</section>

<!-- FOOTER -->

<footer class="text-center p-4">

<h4>🌿 Tanaman Kebun</h4>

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