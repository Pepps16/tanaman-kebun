<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $tanaman->nama_tanaman }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <a href="{{ route('frontend') }}" class="btn btn-success mb-4">
        ← Kembali
    </a>

    <div class="card shadow">

        <div class="row g-0">

            <div class="col-md-6">

                <img src="{{ asset('gambar/'.$tanaman->gambar) }}"
                     class="img-fluid h-100"
                     style="object-fit:cover;">

            </div>

            <div class="col-md-6">

                <div class="card-body">

                    <h2 class="text-success fw-bold">

                        {{ $tanaman->nama_tanaman }}

                    </h2>

                    <hr>

                    <p><strong>Jenis :</strong> {{ $tanaman->jenis }}</p>

                    <p><strong>Umur :</strong> {{ $tanaman->umur }} Tahun</p>

                    <p><strong>Lokasi :</strong> {{ $tanaman->lokasi_penanaman }}</p>

                    <p><strong>Perawatan :</strong> {{ $tanaman->jenis_perawatan }}</p>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>