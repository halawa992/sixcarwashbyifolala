<table border="1">
    <thead>
        <tr>
            <th colspan="7" style="text-align: center; font-size: 16px;">LAPORAN STEAM CUCI KENDARAAN SIXCARWASH</th>
        </tr>
        <tr>
            <th colspan="7" style="text-align: center;">Tanggal Cetak: {{ date('d-m-Y') }}</th>
        </tr>
        <tr>
            <th>No</th>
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
            <td>{{ $index + 1 }}</td>
            <td>{{ \Carbon\Carbon::parse($unit->tanggal)->format('d-m-Y') }}</td>
            <td>{{ $unit->jenis_kendaraan }}</td>
            <td>{{ $unit->plat_nomor ?? '-' }}</td>
            <td>{{ $unit->nama_penyuci_1 }}</td>
            <td>{{ $unit->nama_penyuci_2 ?? '-' }}</td>
            <td>{{ $unit->harga }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="6" style="text-align: right;">Total Pendapatan:</th>
            <th>{{ $totalPendapatan }}</th>
        </tr>
    </tfoot>
</table>