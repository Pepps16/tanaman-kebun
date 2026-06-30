<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Tanaman Kebun</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#2e7d32,#66bb6a);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-card{
            border:none;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 15px 35px rgba(0,0,0,.25);
        }

        .logo{
            font-size:70px;
        }

        .btn-success{
            border-radius:10px;
        }

        .form-control{
            border-radius:10px;
        }

        .card-header{
            background:white;
            border:none;
        }

        .card-footer{
            background:white;
            border:none;
        }
    </style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card login-card">

<div class="card-header text-center pt-4">

<img src="{{ asset('logo/logo.png') }}"
     width="90"
     class="mb-3">

<h2 class="fw-bold text-success">
    Tanaman Kebun
</h2>

<p class="text-muted">
    Login Administrator
</p>

</div>

<div class="card-body px-4">

@if(session('status'))

<div class="alert alert-success">

{{ session('status') }}

</div>

@endif

<form method="POST" action="{{ route('login') }}">

@csrf

<div class="mb-3">

<label class="form-label fw-bold">

Email

</label>

<input
type="email"
name="email"
class="form-control"
value="{{ old('email') }}"
required
autofocus>

@error('email')

<div class="text-danger mt-1">

{{ $message }}

</div>

@enderror

</div>

<div class="mb-3">

<label class="form-label fw-bold">

Password

</label>

<div class="input-group">

<input
type="password"
name="password"
id="password"
class="form-control"
required>

<button
type="button"
class="btn btn-outline-secondary"
onclick="lihatPassword()">

👁

</button>

</div>

@error('password')

<div class="text-danger mt-1">

{{ $message }}

</div>

@enderror

</div>

<div class="form-check mb-3">

<input
class="form-check-input"
type="checkbox"
name="remember"
id="remember">

<label class="form-check-label">

Remember Me

</label>

</div>

<div class="d-grid">

<button class="btn btn-success btn-lg">

Login

</button>

</div>

@if(Route::has('password.request'))

<div class="text-center mt-3">

<a href="{{ route('password.request') }}">

Lupa Password?

</a>

</div>

@endif

</form>

</div>

<div class="card-footer text-center">

<small class="text-muted">

© 2026 Tanaman Kebun

</small>

</div>

</div>

</div>

</div>

</div>

<script>

function lihatPassword(){

let x=document.getElementById("password");

if(x.type==="password"){

x.type="text";

}else{

x.type="password";

}

}

</script>

</body>
</html>