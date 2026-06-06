<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Barang;
use App\Models\Pembelian;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the cashier dashboard with real-time statistics.
     */
    public function index()
    {
        $today = Carbon::today()->toDateString();
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

        // 1. Summary Cards (top section)
        $totalTransaksiHariIni = Penjualan::whereDate('tanggal_pesan', $today)->count();
        
        $totalPendapatanHariIni = DetailPenjualan::whereHas('penjualan', function ($q) use ($today) {
            $q->whereDate('tanggal_pesan', $today);
        })->sum('total_harga');

        $totalPendapatanBulanIni = DetailPenjualan::whereHas('penjualan', function ($q) use ($startOfMonth, $endOfMonth) {
            $q->whereBetween('tanggal_pesan', [$startOfMonth, $endOfMonth]);
        })->sum('total_harga');

        $jumlahPembelianPending = Pembelian::where('status', 'pending')->count();

        // 2. Stock Warning Section
        // Products with stock <= 5 but > 0
        $lowStockProducts = Barang::with('kategori')
            ->where('stok', '>', 0)
            ->where('stok', '<=', 5)
            ->orderBy('stok', 'asc')
            ->get();

        // Products with stock = 0
        $outOfStockProducts = Barang::with('kategori')
            ->where('stok', 0)
            ->orderBy('nama', 'asc')
            ->get();

        // 3. Recent Activity
        // Last 5 sales transactions
        $recentSales = Penjualan::with(['kasir', 'details.barang'])
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        // Pending supplier purchases
        $pendingPurchases = Pembelian::with(['barang', 'supplier'])
            ->where('status', 'pending')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        // 5. Sales Chart (Last 7 Days)
        $chartLabels = [];
        $chartData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dateStr = $date->toDateString();
            
            // Format labels for the chart, e.g., "05 Jun"
            $chartLabels[] = $date->translatedFormat('d M');
            
            // Calculate daily revenue sum
            $dailyRevenue = DetailPenjualan::whereHas('penjualan', function ($q) use ($dateStr) {
                $q->whereDate('tanggal_pesan', $dateStr);
            })->sum('total_harga');

            $chartData[] = (float)$dailyRevenue;
        }

        return view('dashboard', compact(
            'totalTransaksiHariIni',
            'totalPendapatanHariIni',
            'totalPendapatanBulanIni',
            'jumlahPembelianPending',
            'lowStockProducts',
            'outOfStockProducts',
            'recentSales',
            'pendingPurchases',
            'chartLabels',
            'chartData'
        ));
    }
}
