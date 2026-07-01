@extends('layouts.admin')

@section('content')

<div class="card shadow">

    <div class="card-header bg-warning">

        <h3 class="mb-0">
            ✏️ Edit Data Tanaman
        </h3>

    </div>

    <div class="card-body">

        <form action="{{ route('tanaman.update', $tanaman->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label class="form-label">
                    Foto Saat Ini
                </label>

                <br>

                <img src="{{ asset('gambar/'.$tanaman->gambar) }}"
                     width="180"
                     class="img-thumbnail shadow">

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Ganti Foto
                </label>

                <input type="file"
                       name="gambar"
                       class="form-control">

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti foto.
                </small>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Nama Tanaman
                </label>

                <input type="text"
                       name="nama_tanaman"
                       class="form-control"
                       value="{{ $tanaman->nama_tanaman }}"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Jenis Tanaman
                </label>

                <select name="jenis"
                        class="form-select">

                    <option {{ $tanaman->jenis=='Tanaman Hias' ? 'selected' : '' }}>
                        Tanaman Hias
                    </option>

                    <option {{ $tanaman->jenis=='Tanaman Buah' ? 'selected' : '' }}>
                        Tanaman Buah
                    </option>

                    <option {{ $tanaman->jenis=='Tanaman Sayur' ? 'selected' : '' }}>
                        Tanaman Sayur
                    </option>

                    <option {{ $tanaman->jenis=='Tanaman Obat' ? 'selected' : '' }}>
                        Tanaman Obat
                    </option>

                    <option {{ $tanaman->jenis=='Sukulen' ? 'selected' : '' }}>
                        Sukulen
                    </option>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Umur Tanaman
                </label>

                <div class="input-group">

                    <input type="number"
                           name="umur"
                           class="form-control"
                           value="{{ $tanaman->umur }}"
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
                       value="{{ $tanaman->lokasi_penanaman }}"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Jenis Perawatan
                </label>

                <textarea
                    name="jenis_perawatan"
                    rows="4"
                    class="form-control"
                    required>{{ $tanaman->jenis_perawatan }}</textarea>

            </div>
            <div class="mb-3">

<label class="form-label">
Deskripsi Tanaman
</label>

<textarea
name="deskripsi"
rows="4"
class="form-control">{{ $tanaman->deskripsi }}</textarea>

</div>
<div class="mb-3">

<label class="form-label">
Manfaat Tanaman
</label>

<textarea
name="manfaat"
rows="5"
class="form-control">{{ $tanaman->manfaat }}</textarea>

</div>

            <button class="btn btn-warning">

                <i class="bi bi-pencil-square"></i>

                Update Data

            </button>

            <a href="{{ route('tanaman.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection