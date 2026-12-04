<?php

namespace App\Http\Controllers;

use App\Models\CafeSale;
use App\Models\UnitRecord;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 1. Data untuk Kartu Statistik
        $totalCafeSales = CafeSale::count();
        $totalCafeRevenue = CafeSale::sum('total_harga');
        
        $totalSteamUnits = UnitRecord::count();
        $totalSteamRevenue = UnitRecord::sum('harga');
        
        $totalUsers = User::count();

        // 2. Data untuk Grafik (Perbandingan Pendapatan)
        $chartData = [
            'labels' => ['Pendapatan Cafe', 'Pendapatan Steam'],
            'data' => [$totalCafeRevenue, $totalSteamRevenue],
        ];

        return view('admin.dashboard', compact(
            'totalCafeSales', 
            'totalCafeRevenue', 
            'totalSteamUnits', 
            'totalSteamRevenue', 
            'totalUsers',
            'chartData'
        ));
    }
}