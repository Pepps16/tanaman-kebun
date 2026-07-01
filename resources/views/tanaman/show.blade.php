<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Tanaman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>🌿 Detail Tanaman</h3>

</div>

<div class="card-body">

<div class="text-center mb-4">

<img src="{{ asset('gambar/'.$tanaman->gambar) }}"
class="img-fluid rounded shadow"
width="300">

</div>

<table class="table table-bordered">

<tr>
<th width="220">Nama Tanaman</th>
<td>{{ $tanaman->nama_tanaman }}</td>
</tr>

<tr>
<th>Jenis</th>
<td>{{ $tanaman->jenis }}</td>
</tr>

<tr>
<th>Umur</th>
<td>{{ $tanaman->umur }} Tahun</td>
</tr>

<tr>
<th>Lokasi</th>
<td>{{ $tanaman->lokasi_penanaman }}</td>
</tr>

<tr>
<th>Perawatan</th>
<td>{{ $tanaman->jenis_perawatan }}</td>
</tr>

</table>

<div class="mt-4">

<h4 class="text-success">
📖 Deskripsi
</h4>

<div class="alert alert-light border">

{{ $tanaman->deskripsi }}

</div>

</div>

<div class="mt-4">

<h4 class="text-success">
💚 Manfaat
</h4>

<div class="alert alert-success">

{!! nl2br(e($tanaman->manfaat)) !!}

</div>

</div>

<a href="{{ route('frontend') }}" class="btn btn-success">

← Kembali

</a>

</div>

</div>

</div>

</body>
</html>