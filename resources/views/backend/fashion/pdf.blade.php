<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Koleksi Fashion</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #222;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #1b4332;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            color: #1b4332;
            font-size: 18px;
        }
        .header p {
            margin: 4px 0 0;
            font-size: 11px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #1b4332;
            color: #ffffff;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f4f6f5;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 11px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA KOLEKSI FASHION</h2>
        <p>UAS Praktikum Rekayasa Web - Program Studi Sistem Informasi S-1 Universitas Pamulang</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="14%">ID Fashion</th>
                <th width="15%" class="text-center">Gambar</th>
                <th width="28%">Nama Item</th>
                <th width="12%">Ukuran</th>
                <th width="13%">Warna</th>
                <th width="13%">Brand</th>
            </tr>
        </thead>
        <tbody>
            @forelse($fashions as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $item->id_fashion }}</strong></td>
                    <td class="text-center">
                        @if(!str_starts_with($item->gambar, 'dummy/') && file_exists(public_path('storage/' . $item->gambar)))
                            <img src="{{ public_path('storage/' . $item->gambar) }}" width="50" height="50" style="object-fit: cover;">
                        @else
                            <span>-</span>
                        @endif
                    </td>
                    <td>{{ $item->nama_item }}</td>
                    <td>{{ $item->ukuran }}</td>
                    <td>{{ $item->warna }}</td>
                    <td>{{ $item->brand }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data koleksi fashion.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }} WIB
    </div>
</body>
</html>
