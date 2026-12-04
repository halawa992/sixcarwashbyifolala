<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Steam Cuci</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 5px; }
        p { text-align: center; margin-top: 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
    </style>
</head>
<body>

    <h2>LAPORAN STEAM CUCI KENDARAAN</h2>
    <p>SIXCARWASH - Tanggal Cetak: {{ date('d-m-Y') }}</p>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Plat Nomor</th>
                <th>Penyuci 1</th>
                <th>Penyuci 2</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($units as $index => $unit)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($unit->tanggal)->format('d-m-Y') }}</td>
                <td class="text-center">{{ $unit->jenis_kendaraan }}</td>
                <td>{{ $unit->plat_nomor ?? '-' }}</td>
                <td>{{ $unit->nama_penyuci_1 }}</td>
                <td>{{ $unit->nama_penyuci_2 ?? '-' }}</td>
                <td>Rp {{ number_format($unit->harga, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" class="text-end">Total Pendapatan:</th>
                <th class="fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

</body>
</html>