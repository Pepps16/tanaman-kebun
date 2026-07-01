@extends('layouts.admin')

@section('content')

<div class="card shadow">

    <div class="card-header bg-success text-white">

        <h3 class="mb-0">
            🌱 Tambah Data Tanaman
        </h3>

    </div>

    <div class="card-body">

        <form action="{{ route('tanaman.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label">Foto Tanaman</label>
                <input type="file"
       name="gambar"
       id="gambar"
       class="form-control"
       required>

       <br>

<img id="preview"
     src=""
     width="200"
     class="rounded shadow"
     style="display:none;">
            </div>
            

            <div class="mb-3">
                <label class="form-label">Nama Tanaman</label>
                <input type="text"
                       name="nama_tanaman"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Tanaman</label>

                <select name="jenis"
                        class="form-select"
                        required>

                    <option value="">-- Pilih Jenis --</option>

                    <option>Tanaman Hias</option>
                    <option>Tanaman Buah</option>
                    <option>Tanaman Sayur</option>
                    <option>Tanaman Obat</option>
                    <option>Sukulen</option>

                </select>

            </div>

            <div class="mb-3">
                <label class="form-label">Umur Tanaman</label>

                <div class="input-group">

                    <input type="number"
                           name="umur"
                           class="form-control"
                           required>

                    <span class="input-group-text">
                        Tahun
                    </span>

                </div>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Lokasi Penanaman
                </label>

                <input type="text"
                       name="lokasi_penanaman"
                       class="form-control"
                       required>

            </div>

<!-- Jenis Perawatan -->
<div class="mb-3">

    <label class="form-label">
        Jenis Perawatan
    </label>

    <textarea
        name="jenis_perawatan"
        rows="4"
        class="form-control"
        required></textarea>

</div>

<!-- Deskripsi -->
<div class="mb-3">

    <label class="form-label">
        Deskripsi Tanaman
    </label>

    <textarea
        name="deskripsi"
        rows="4"
        class="form-control"
        placeholder="Masukkan deskripsi tanaman..."></textarea>

</div>

<!-- Manfaat -->
<div class="mb-3">

    <label class="form-label">
        Manfaat Tanaman
    </label>

    <textarea
        name="manfaat"
        rows="5"
        class="form-control"
        placeholder="Masukkan manfaat tanaman..."></textarea>

</div>

            <button class="btn btn-success">

                <i class="bi bi-save"></i>

                Simpan

            </button>

            <a href="{{ route('tanaman.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>
<script>

document.getElementById('gambar').addEventListener('change', function(e){

    const file = e.target.files[0];

    if(file){

        document.getElementById('preview').src = URL.createObjectURL(file);

        document.getElementById('preview').style.display = 'block';

    }

});

</script>
@endsection