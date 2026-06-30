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
            background:#f5f7fa;
        }

        .navbar{
            background:#2e7d32;
        }

        .navbar-brand,
        .nav-link{
            color:white !important;
            
        }

        .card{
            border:none;
            border-radius:15px;
        }

        footer{
            margin-top:50px;
            text-align:center;
            color:#777;
            padding:20px;
        }
        .card{
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
    box-shadow:0 15px 30px rgba(0,0,0,.2);
}
body{
    background:#f4f7f8;
}
        
    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand fw-bold" href="/dashboard">
<h5 id="jam"></h5>
<p>

{{ now()->translatedFormat('l, d F Y') }}

</p>
<script>
setInterval(function(){

document.getElementById('jam').innerHTML =
new Date().toLocaleTimeString();

},1000);
</script>
🌿 Tanaman Kebun

</a>

<button class="navbar-toggler bg-light" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="/dashboard">
<i class="bi bi-speedometer2"></i> Dashboard
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{ route('tanaman.index') }}">
<i class="bi bi-tree"></i> Data Tanaman
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{ route('tanaman.create') }}">
<i class="bi bi-plus-circle"></i> Tambah
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{ route('tanaman.pdf') }}">
<i class="bi bi-file-earmark-pdf"></i> PDF
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/">
<i class="bi bi-house"></i> Beranda
</a>
</li>

<li class="nav-item">
@if($errors->any())

<div class="alert alert-danger">

<ul class="mb-0">

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif
<form action="{{ route('logout') }}" method="POST">

@csrf

<button class="btn btn-danger btn-sm mt-1">

Logout

</button>

</form>

</li>

</ul>

</div>

</div>

</nav>

<div class="container mt-4">

@yield('content')

</div>

<footer>

© 2026 Tanaman Kebun

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: "{{ session('success') }}",
    timer: 2000,
    showConfirmButton: false
});
</script>
@endif
<footer class="bg-success text-center text-white mt-5 p-3">

© 2026 Tanaman Kebun | Dibuat oleh Apep

</footer>
</body>

</html>