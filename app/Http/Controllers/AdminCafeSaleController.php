<?php

namespace App\Http\Controllers;

use App\Models\CafeSale;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Tambahan untuk PDF

class AdminCafeSaleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        // Logika Pencarian & Pagination
        $sales = CafeSale::when($search, function ($query, $search) {
            return $query->where('nama_menu', 'like', "%{$search}%")
                         ->orWhere('tanggal', 'like', "%{$search}%");
        })->latest()->paginate(10)->withQueryString();

        return view('admin.cafe-sales.index', compact('sales'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'nama_menu' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $validated['total_harga'] = $validated['jumlah'] * $validated['harga_satuan'];
        CafeSale::create($validated);

        return redirect()->route('admin.cafe-sales.index')->with('success', 'Data penjualan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'nama_menu' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $validated['total_harga'] = $validated['jumlah'] * $validated['harga_satuan'];
        $sale = CafeSale::findOrFail($id);
        $sale->update($validated);

        return redirect()->route('admin.cafe-sales.index')->with('success', 'Data penjualan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $sale = CafeSale::findOrFail($id);
        $sale->delete();
        return redirect()->route('admin.cafe-sales.index')->with('success', 'Data penjualan berhasil dihapus!');
    }

    // FITUR BARU: Cetak Struk PDF
    public function printReceipt($id)
    {
        $sale = CafeSale::findOrFail($id);
        
        // Load view khusus struk
        $pdf = Pdf::loadView('admin.cafe-sales.receipt', compact('sale'));
        
        // Setting ukuran kertas thermal (80mm x 150mm) dalam poin
        $pdf->setPaper([0, 0, 226.77, 425.20], 'portrait');

        return $pdf->stream('Struk_Cafe_' . $sale->id . '.pdf');
    }
}