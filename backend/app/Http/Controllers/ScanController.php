<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\LogScan;
use App\Services\TiketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScanController extends Controller
{
    protected $tiketService;

    public function __construct(TiketService $tiketService)
    {
        $this->tiketService = $tiketService;
    }

    /**
     * Process exit scan
     */
    public function scanKeluar(Request $request)
    {
        $request->validate([
            'kode_tiket' => 'required|string'
        ]);

        $user = $request->user();
        
        // Find the transaction by ticket code
        $transaksi = Transaksi::with(['jenisTiket', 'userMasuk', 'userKeluar'])
            ->where('kode_tiket', $request->kode_tiket)
            ->first();

        if (!$transaksi) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket not found'
            ], 404);
        }

        // Check if ticket has already exited
        if ($transaksi->status !== 'aktif') {
            return response()->json([
                'success' => false,
                'message' => 'Ticket has already exited or is invalid'
            ], 400);
        }
        
        // Calculate denda if applicable
        $denda = $this->tiketService->hitungDenda($transaksi);
        
        // Update transaction status and set exit time
        $transaksi->update([
            'user_keluar_id' => $user->id,
            'tanggal_keluar' => now(),
            'status' => 'keluar',
            'denda' => $denda,
            'total_bayar' => $transaksi->harga + $denda
        ]);

        // Log the scan
        LogScan::create([
            'transaksi_id' => $transaksi->id,
            'user_id' => $user->id,
            'jenis_scan' => 'keluar',
            'waktu_scan' => now(),
            'keterangan' => 'Scan keluar tiket'
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'tiket' => $transaksi,
                'denda' => $denda,
                'total_bayar' => $transaksi->total_bayar,
                'durasi_parkir' => $transaksi->getDurasiJamAttribute() . ' jam'
            ]
        ]);
    }

    /**
     * Validate ticket code
     */
    public function validateTiket($kode)
    {
        $transaksi = Transaksi::with(['jenisTiket', 'userMasuk', 'userKeluar'])
            ->where('kode_tiket', $kode)
            ->first();

        if (!$transaksi) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $transaksi
        ]);
    }
}