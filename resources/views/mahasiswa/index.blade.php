<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
        }
        .btn-edit {
            background: yellow;
            padding: 5px 10px;
        }
        .btn-hapus {
            background: red;
            color: white;
            padding: 5px 10px;
        }
    </style>
</head>
<body>

<h2>DATA MAHASISWA</h2>

<table>
    <tr>
        <th>NO</th>
        <th>MAHASISWA</th>
        <th>LAHIR</th>
        <th>PROGRAM STUDI</th>
        <th>AKSI</th>
    </tr>

    @foreach ($mahasiswa as $index => $mhs)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>
            {{ $mhs['nim'] }} <br>
            {{ $mhs['nama'] }}
        </td>
        <td>
            {{ $mhs['tempat'] }}, {{ $mhs['tanggal'] }} <br>
            {{ $mhs['jk'] }}
        </td>
        <td>{{ $mhs['prodi'] }}</td>
        <td>
            <button class="btn-edit">Edit</button>
            <button class="btn-hapus">Hapus</button>
        </td>
    </tr>
    @endforeach

</table>

</body>
</html>