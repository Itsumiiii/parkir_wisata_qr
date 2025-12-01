<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\JenisTiket;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics
     */
    public function stats(Request $request)
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->month;
        $thisYear = Carbon::now()->year;
        $user = $request->user();
        
        // Total tiket hari ini
        $tiketHariIni = Transaksi::whereDate('tanggal_masuk', $today)->count();
        
        // Total tiket aktif (belum keluar)
        $tiketAktif = Transaksi::where('status', 'aktif')->count();
        
        // Pendapatan hari ini - HANYA tiket yang sudah keluar atau masih aktif
        $pendapatanHariIni = Transaksi::whereDate('tanggal_masuk', $today)
            ->sum('total_bayar');
        
        // Total pendapatan bulan ini
        $pendapatanBulanIni = Transaksi::whereMonth('tanggal_masuk', $thisMonth)
            ->whereYear('tanggal_masuk', $thisYear)
            ->sum('total_bayar');
            
        // Tiket per loket HARI INI
        $tiketLoketA = Transaksi::where('loket', 'A')
            ->whereDate('tanggal_masuk', $today)
            ->count();
        $tiketLoketB = Transaksi::where('loket', 'B')
            ->whereDate('tanggal_masuk', $today)
            ->count();
        
        // Pendapatan per loket HARI INI
        $pendapatanLoketA = Transaksi::where('loket', 'A')
            ->whereDate('tanggal_masuk', $today)
            ->sum('total_bayar');
        $pendapatanLoketB = Transaksi::where('loket', 'B')
            ->whereDate('tanggal_masuk', $today)
            ->sum('total_bayar');

        return response()->json([
            'tiket_hari_ini' => $tiketHariIni,
            'tiket_aktif' => $tiketAktif,
            'pendapatan_hari_ini' => $pendapatanHariIni ?? 0,
            'pendapatan_bulan_ini' => $pendapatanBulanIni ?? 0,
            'tiket_loket_a' => $tiketLoketA,
            'tiket_loket_b' => $tiketLoketB,
            'pendapatan_loket_a' => $pendapatanLoketA ?? 0,
            'pendapatan_loket_b' => $pendapatanLoketB ?? 0,
            'waktu_sekarang' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Get recent tickets
     */
    public function recentTickets(Request $request)
    {
        $user = $request->user();
        
        $recentTickets = Transaksi::with(['jenisTiket', 'userMasuk'])
            ->orderBy('tanggal_masuk', 'desc')
            ->limit(10)
            ->get();

        return response()->json($recentTickets);
    }
    
    /**
     * Get admin-specific statistics
     */
    public function adminStats(Request $request)
    {
        // Only accessible by admin users due to middleware
        $user = $request->user();
        
        // Additional admin-specific stats can be added here
        $totalUsers = \App\Models\User::count();
        $totalJenisTiket = JenisTiket::count();
        $totalTransaksi = Transaksi::count();
        
        return response()->json([
            'total_users' => $totalUsers,
            'total_jenis_tiket' => $totalJenisTiket,
            'total_transaksi' => $totalTransaksi,
        ]);
    }
}