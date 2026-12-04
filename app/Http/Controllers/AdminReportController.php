<?php

namespace App\Http\Controllers;

use App\Models\CafeSale;
use App\Models\UnitRecord;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminReportController extends Controller
{
    // ==========================================
    // LAPORAN CAFE
    // ==========================================

    public function cafeIndex()
    {
        $sales = CafeSale::orderBy('tanggal', 'desc')->get();
        $totalPendapatan = $sales->sum('total_harga');
        $totalTransaksi = $sales->count();

        return view('admin.reports.cafe', compact('sales', 'totalPendapatan', 'totalTransaksi'));
    }

    public function exportPdfCafe()
    {
        $sales = CafeSale::orderBy('tanggal', 'desc')->get();
        $totalPendapatan = $sales->sum('total_harga');
        $totalTransaksi = $sales->count();

        $pdf = Pdf::loadView('admin.reports.cafe_pdf', compact('sales', 'totalPendapatan', 'totalTransaksi'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('Laporan_Penjualan_Cafe_' . date('Ymd') . '.pdf');
    }

    public function exportExcelCafe()
    {
        $sales = CafeSale::orderBy('tanggal', 'desc')->get();
        $totalPendapatan = $sales->sum('total_harga');
        
        $fileName = 'Laporan_Penjualan_Cafe_' . date('Ymd') . '.xls';

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$fileName\"");

        return view('admin.reports.cafe_excel', compact('sales', 'totalPendapatan'));
    }

    // ==========================================
    // LAPORAN STEAM
    // ==========================================

    public function steamIndex()
    {
        $units = UnitRecord::orderBy('tanggal', 'desc')->get();
        $totalPendapatan = $units->sum('harga');
        $totalUnit = $units->count();

        return view('admin.reports.steam', compact('units', 'totalPendapatan', 'totalUnit'));
    }

    public function exportPdfSteam()
    {
        $units = UnitRecord::orderBy('tanggal', 'desc')->get();
        $totalPendapatan = $units->sum('harga');
        $totalUnit = $units->count();

        $pdf = Pdf::loadView('admin.reports.steam_pdf', compact('units', 'totalPendapatan', 'totalUnit'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('Laporan_Steam_' . date('Ymd') . '.pdf');
    }

    public function exportExcelSteam()
    {
        $units = UnitRecord::orderBy('tanggal', 'desc')->get();
        $totalPendapatan = $units->sum('harga');
        
        $fileName = 'Laporan_Steam_' . date('Ymd') . '.xls';

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$fileName\"");

        return view('admin.reports.steam_excel', compact('units', 'totalPendapatan'));
    }
}