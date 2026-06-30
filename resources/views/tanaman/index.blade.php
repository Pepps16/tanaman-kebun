@extends('layouts.admin')

@section('content')
@if(session('success'))

<div class="alert alert-success alert-dismissible fade show" role="alert">

    <i class="bi bi-check-circle-fill"></i>

    {{ session('success') }}

    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

</div>

@endif

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold text-success">
            🌿 Data Tanaman Kebun
        </h2>
        <small class="text-muted">
            Kelola seluruh data tanaman kebun
        </small>
    </div>

    <div>

        <a href="{{ route('tanaman.create') }}" class="btn btn-success">

            <i class="bi bi-plus-circle"></i>

            Tambah Tanaman

        </a>

        <a href="{{ route('tanaman.pdf') }}" class="btn btn-danger">

            <i class="bi bi-file-earmark-pdf"></i>

            Export PDF

        </a>

    </div>

</div>
<a href="/" class="btn btn-success">
    Beranda
</a>

    <div class="card shadow">

<div class="card-body">

<table id="myTable" class="table table-hover align-middle">

<thead class="table-success">
<tr>
    <th>No</th>
    <th>Foto</th>
    <th>Nama Tanaman</th>
    <th>Jenis</th>
    <th>Umur</th>
    <th>Lokasi</th>
    <th>Perawatan</th>
    <th width="120">Aksi</th>
</tr>
</thead>
            


<tbody>

@foreach($tanamans as $tanaman)

<tr>

<td>{{ $loop->iteration }}</td>

<td>
    <img src="{{ asset('gambar/'.$tanaman->gambar) }}"
         width="80"
         height="80"
         class="rounded shadow"
         style="object-fit:cover;">
</td>

<td>{{ $tanaman->nama_tanaman }}</td>

<td>

@if($tanaman->jenis=='Tanaman Hias')
<span class="badge bg-success">
{{ $tanaman->jenis }}
</span>

@elseif($tanaman->jenis=='Tanaman Buah')
<span class="badge bg-warning text-dark">
{{ $tanaman->jenis }}
</span>

@elseif($tanaman->jenis=='Tanaman Sayur')
<span class="badge bg-primary">
{{ $tanaman->jenis }}
</span>

@else
<span class="badge bg-secondary">
{{ $tanaman->jenis }}
</span>
@endif

</td>

<td>{{ $tanaman->umur }} Tahun</td>

<td>{{ $tanaman->lokasi_penanaman }}</td>

<td>{{ $tanaman->jenis_perawatan }}</td>

<td>

<a href="{{ route('tanaman.edit',$tanaman->id) }}"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

</a>

<form action="{{ route('tanaman.destroy',$tanaman->id) }}"
method="POST"
class="d-inline">

@csrf

@method('DELETE')

<button
type="submit"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus data ini?')">

<i class="bi bi-trash"></i>

</button>

</form>

</td>

</tr>

@endforeach

</tbody>

    </table>

</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function () {
    $('#myTable').DataTable();
});
</script>
</div>

@endsection