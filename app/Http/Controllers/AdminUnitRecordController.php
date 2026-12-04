<?php

namespace App\Http\Controllers;

use App\Models\UnitRecord;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminUnitRecordController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $units = UnitRecord::when($search, function ($query, $search) {
            return $query->where('plat_nomor', 'like', "%{$search}%")
                         ->orWhere('nama_penyuci_1', 'like', "%{$search}%")
                         ->orWhere('nama_penyuci_2', 'like', "%{$search}%");
        })->latest()->paginate(10)->withQueryString();

        return view('admin.unit-records.index', compact('units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jenis_kendaraan' => 'required|in:Mobil,Motor',
            'plat_nomor' => 'nullable|string|max:20',
            'nama_penyuci_1' => 'required|string|max:255',
            'nama_penyuci_2' => 'nullable|string|max:255',
            'harga' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);

        if ($validated['jenis_kendaraan'] === 'Motor') {
            $validated['nama_penyuci_2'] = null;
        }

        UnitRecord::create($validated);

        return redirect()->route('admin.unit-records.index')->with('success', 'Catatan unit berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jenis_kendaraan' => 'required|in:Mobil,Motor',
            'plat_nomor' => 'nullable|string|max:20',
            'nama_penyuci_1' => 'required|string|max:255',
            'nama_penyuci_2' => 'nullable|string|max:255',
            'harga' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);

        if ($validated['jenis_kendaraan'] === 'Motor') {
            $validated['nama_penyuci_2'] = null;
        }

        $unit = UnitRecord::findOrFail($id);
        $unit->update($validated);

        return redirect()->route('admin.unit-records.index')->with('success', 'Catatan unit berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $unit = UnitRecord::findOrFail($id);
        $unit->delete();
        return redirect()->route('admin.unit-records.index')->with('success', 'Catatan unit berhasil dihapus!');
    }

    // FITUR BARU: Cetak Struk PDF
    public function printReceipt($id)
    {
        $unit = UnitRecord::findOrFail($id);
        
        $pdf = Pdf::loadView('admin.unit-records.receipt', compact('unit'));
        $pdf->setPaper([0, 0, 226.77, 425.20], 'portrait');

        return $pdf->stream('Struk_Steam_' . $unit->id . '.pdf');
    }
}