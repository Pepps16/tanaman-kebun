@extends('layouts.admin')

@section('content')

<h2 class="fw-bold mb-4">
🌿 Dashboard Admin Tanaman Kebun
</h2>

<div class="row">

<div class="col-md-3 mb-3">

<div class="card bg-success text-white shadow">

<div class="card-body">

<h5>Total Tanaman</h5>

<h1>{{ $total }}</h1>

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card bg-primary text-white shadow">

<div class="card-body">

<h5>Tanaman Hias</h5>

<h1>{{ $hias }}</h1>

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card bg-warning shadow">

<div class="card-body">

<h5>Tanaman Buah</h5>

<h1>{{ $buah }}</h1>

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card bg-danger text-white shadow">

<div class="card-body">

<h5>Tanaman Obat</h5>

<h1>{{ $obat }}</h1>

</div>

</div>

</div>

</div>

<div class="card shadow mt-4">

<div class="card-body">

<h4>Selamat Datang 👋</h4>

<p>

Selamat datang di Sistem Informasi <b>Tanaman Kebun</b>.

Gunakan menu di sebelah kiri untuk mengelola data tanaman, mencetak laporan PDF, dan melihat informasi tanaman.

</p>

</div>

</div>

@endsection