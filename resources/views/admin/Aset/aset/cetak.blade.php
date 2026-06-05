<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Aset</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
        }
        td, th {
            padding: 6px;
        }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Data Aset Perpustakaan Ibrahimy</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Aset</th>
                <th>Kategori</th>
                <th>Jenis</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($aset as $i => $item)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->kategori->kategori ?? '-' }}</td>
                    <td>{{ $item->kategori->jenis ?? '-' }}</td>
                    @php
                        $jumlah = App\Models\Aset\Aset_unit::where('aset_id', $item->id)->count();
                    @endphp
                    <td class="text-center">{{ $jumlah }} Unit</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br><br>
    <br><br>
<div style="text-align:right">
    <p>{{ now()->translatedFormat('d F Y') }}</p>
    <p><strong>Admin Aset</strong></p>
    <br>

    {{-- QR Code --}}
    <div style="text-align:right;">
        {!! QrCode::size(80)->generate('Laporan Aset - Dicetak pada '.now()->format('d/m/Y H:i')) !!}
    </div>

    <br>
    <p>(___________________)</p>
</div>

</body>
</html>
