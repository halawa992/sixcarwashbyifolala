<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Steam</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 12px; color: #000; margin: 0; padding: 10px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .line { border-top: 1px dashed #000; margin: 10px 0; }
        .bold { font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 2px 0; vertical-align: top; }
    </style>
</head>
<body>
    <div class="text-center">
        <h3 style="margin: 0;">SIXCARWASH</h3>
        <p style="margin: 0;">Steam Cuci Kendaraan</p>
        <p style="margin: 0; font-size: 10px;">Jl. Pajajaran No. 36, Pamulang</p>
    </div>
    
    <div class="line"></div>
    
    <table>
        <tr><td>No. Transaksi</td><td class="text-right">#ST-{{ str_pad($unit->id, 5, '0', STR_PAD_LEFT) }}</td></tr>
        <tr><td>Tanggal</td><td class="text-right">{{ \Carbon\Carbon::parse($unit->tanggal)->format('d/m/Y') }}</td></tr>
        <tr><td>Kendaraan</td><td class="text-right">{{ $unit->jenis_kendaraan }} ({{ $unit->plat_nomor ?? '-' }})</td></tr>
    </table>
    
    <div class="line"></div>
    
    <table>
        <tr class="bold">
            <td>Layanan</td>
            <td class="text-right">Total</td>
        </tr>
        <tr>
            <td>Cuci {{ $unit->jenis_kendaraan }}<br><small>Penyuci: {{ $unit->nama_penyuci_1 }} {{ $unit->nama_penyuci_2 ? '& '.$unit->nama_penyuci_2 : '' }}</small></td>
            <td class="text-right">Rp {{ number_format($unit->harga, 0, ',', '.') }}</td>
        </tr>
    </table>
    
    <div class="line"></div>
    
    <table>
        <tr class="bold">
            <td>TOTAL</td>
            <td class="text-right">Rp {{ number_format($unit->harga, 0, ',', '.') }}</td>
        </tr>
    </table>
    
    <div class="line"></div>
    
    <div class="text-center" style="margin-top: 15px; font-size: 10px;">
        <p style="margin: 0;">Terima Kasih Atas Kunjungan Anda</p>
        <p style="margin: 0;">~ SIXCARWASH ~</p>
    </div>
</body>
</html>