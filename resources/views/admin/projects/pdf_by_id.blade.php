<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Project</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            width: 25%;
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <h2>LAPORAN DETAIL PROJECT</h2>
    <div class="subtitle">Tanggal Cetak : {{ date('d-m-Y') }}</div>

    <table>
        <tr>
            <th>Gambar</th>
            <td>
                @if ($project->image)
                <img src="{{ public_path('images/' . $project->image) }}" alt="{{ $project->title }}"
                    style="width: 200px; height: auto;">
                @else
                -
                @endif
            </td>
        </tr>
        <tr>
            <th>Judul</th>
            <td>{{ $project->title }}</td>
        </tr>
        <tr>
            <th>Deskripsi</th>
            <td>{{ $project->description }}</td>
        </tr>
        <tr>
            <th>Teknologi</th>
            <td>{{ $project->teknologi }}</td>
        </tr>
        <tr>
            <th>Mahasiswa</th>
            <td>{{ $project->mahasiswa }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>{{ $project->status }}</td>
        </tr>
    </table>
</body>

</html>