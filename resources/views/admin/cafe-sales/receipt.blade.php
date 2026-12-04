<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Cafe</title>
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
        <p style="margin: 0;">Cafe & Resto</p>
        <p style="margin: 0; font-size: 10px;">Jl. Pajajaran No. 36, Pamulang</p>
    </div>
    
    <div class="line"></div>
    
    <table>
        <tr><td>No. Transaksi</td><td class="text-right">#CF-{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</td></tr>
        <tr><td>Tanggal</td><td class="text-right">{{ \Carbon\Carbon::parse($sale->tanggal)->format('d/m/Y') }}</td></tr>
    </table>
    
    <div class="line"></div>
    
    <table>
        <tr class="bold">
            <td>Item</td>
            <td class="text-right">Total</td>
        </tr>
        <tr>
            <td>{{ $sale->nama_menu }}<br><small>{{ $sale->jumlah }} x Rp {{ number_format($sale->harga_satuan, 0, ',', '.') }}</small></td>
            <td class="text-right">Rp {{ number_format($sale->total_harga, 0, ',', '.') }}</td>
        </tr>
    </table>
    
    <div class="line"></div>
    
    <table>
        <tr class="bold">
            <td>TOTAL</td>
            <td class="text-right">Rp {{ number_format($sale->total_harga, 0, ',', '.') }}</td>
        </tr>
    </table>
    
    <div class="line"></div>
    
    <div class="text-center" style="margin-top: 15px; font-size: 10px;">
        <p style="margin: 0;">Terima Kasih Atas Kunjungan Anda</p>
        <p style="margin: 0;">~ SIXCARWASH ~</p>
    </div>
</body>
</html>