<!DOCTYPE html>
<html>
<head>
    <title>Data Tanaman</title>

    <style>

        table{

            width:100%;
            border-collapse:collapse;

        }

        table,th,td{

            border:1px solid black;
            padding:8px;

        }

    </style>

</head>

<body>

<h2 align="center">

DATA TANAMAN KEBUN

</h2>

<table>

<tr>

<th>No</th>
<th>Nama</th>
<th>Jenis</th>
<th>Umur</th>
<th>Lokasi</th>
<th>Perawatan</th>

</tr>

@foreach($tanamans as $tanaman)

<tr>

<td>{{ $loop->iteration }}</td>
<td>{{ $tanaman->nama_tanaman }}</td>
<td>{{ $tanaman->jenis }}</td>
<td>{{ $tanaman->umur }}</td>
<td>{{ $tanaman->lokasi_penanaman }}</td>
<td>{{ $tanaman->jenis_perawatan }}</td>

</tr>

@endforeach

</table>

</body>
</html>
