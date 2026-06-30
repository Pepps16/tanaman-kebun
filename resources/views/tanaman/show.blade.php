<!DOCTYPE html>
<html>
<head>
    <title>Detail Tanaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Detail Tanaman</h2>

    <img src="{{ asset('gambar/'.$tanaman->gambar) }}" width="200">

    <table class="table mt-3">
        <tr>
            <th>Nama</th>
            <td>{{ $tanaman->nama_tanaman }}</td>
        </tr>
        <tr>
            <th>Jenis</th>
            <td>{{ $tanaman->jenis }}</td>
        </tr>
        <tr>
            <th>Umur</th>
            <td>{{ $tanaman->umur }}</td>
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

    <a href="{{ route('tanaman.index') }}" class="btn btn-secondary">
        Kembali
    </a>

</div>

</body>
</html>