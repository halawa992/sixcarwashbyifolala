<table border="1">
    <thead>
        <tr>
            <th colspan="6" style="text-align: center; font-size: 16px;">LAPORAN PENJUALAN CAFE & RESTO SIXCARWASH</th>
        </tr>
        <tr>
            <th colspan="6" style="text-align: center;">Tanggal Cetak: {{ date('d-m-Y') }}</th>
        </tr>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Menu</th>
            <th>Jumlah</th>
            <th>Harga Satuan</th>
            <th>Total Harga</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($sales as $index => $sale)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ \Carbon\Carbon::parse($sale->tanggal)->format('d-m-Y') }}</td>
            <td>{{ $sale->nama_menu }}</td>
            <td>{{ $sale->jumlah }}</td>
            <td>{{ $sale->harga_satuan }}</td>
            <td>{{ $sale->total_harga }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="5" style="text-align: right;">Total Pendapatan:</th>
            <th>{{ $totalPendapatan }}</th>
        </tr>
    </tfoot>
</table>