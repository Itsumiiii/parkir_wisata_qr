<?php

namespace App\Services;

use App\Models\Transaksi;
use App\Models\JenisTiket;
use App\Models\User;
use App\Models\LogScan;
use Illuminate\Support\Facades\DB;

class TiketService
{
    protected $qrcodeService;

    public function __construct(QRCodeService $qrcodeService)
    {
        $this->qrcodeService = $qrcodeService;
    }

    /**
     * Create a new ticket
     */
    public function createTiket($data)
    {
        return DB::transaction(function() use ($data) {
            // Get the ticket type
            $jenisTiket = JenisTiket::findOrFail($data['jenis_tiket_id']);
            
            // Generate ticket code
            $kodeTiket = $this->generateKodeTiket($data['loket']);
            
            // Calculate price
            $harga = $this->calculateHarga($jenisTiket, $data);
            
            // Create the transaction
            $tiket = Transaksi::create([
                'kode_tiket' => $kodeTiket,
                'jenis_tiket_id' => $data['jenis_tiket_id'],
                'user_masuk_id' => $data['user_masuk_id'],
                'loket' => $data['loket'],
                'harga' => $harga,
                'tanggal_masuk' => now(),
                'status' => 'aktif',
                'plat_nomor' => $data['plat_nomor'] ?? null,
                'nama_pengunjung' => $data['nama_pengunjung'] ?? null,
                'jumlah_pengunjung' => $data['jumlah_pengunjung'] ?? 1,
                'is_warga_lokal' => $data['is_warga_lokal'] ?? false,
                'harga_manual' => $data['harga_manual'] ?? null,
                'total_bayar' => $harga,
            ]);
            
            // Generate QR code
            $qrCodePath = $this->qrcodeService->generateQRCode($kodeTiket, $data['loket']);
            $tiket->update(['qr_code_path' => $qrCodePath]);
            
            // Log the scan
            LogScan::create([
                'transaksi_id' => $tiket->id,
                'user_id' => $data['user_masuk_id'],
                'jenis_scan' => 'masuk',
                'waktu_scan' => now(),
                'keterangan' => 'Scan masuk tiket'
            ]);
            
            // Refresh the model to get updated data
            $tiket->refresh();
            $tiket->load(['jenisTiket', 'userMasuk']);
            
            return [
                'id' => $tiket->id,
                'kode_tiket' => $tiket->kode_tiket,
                'qr_code_url' => asset('storage/' . $tiket->qr_code_path),
                'total_bayar' => $tiket->total_bayar,
                'tanggal_masuk' => $tiket->tanggal_masuk,
                'jenis_tiket' => $tiket->jenisTiket->nama_jenis,
                'harga' => $tiket->harga,
            ];
        });
    }

    /**
     * Generate ticket code in format: {loket}{date}{sequence}
     */
    public function generateKodeTiket($loket)
    {
        $date = now()->format('Ymd');
        $prefix = $loket . $date;

        $lastTiket = Transaksi::where('kode_tiket', 'LIKE', $prefix . '%')
                              ->orderBy('kode_tiket', 'desc')
                              ->first();

        $sequence = $lastTiket
            ? intval(substr($lastTiket->kode_tiket, -4)) + 1
            : 1;

        return $prefix . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Calculate ticket price based on inputs
     */
    public function calculateHarga($jenisTiket, $data)
    {
        // If a manual price is provided, use that
        if (isset($data['harga_manual']) && $data['harga_manual'] !== null) {
            return $data['harga_manual'];
        }
        
        // If it's a local resident (warga lokal), the price is free
        if (isset($data['is_warga_lokal']) && $data['is_warga_lokal']) {
            return 0;
        }
        
        // Calculate price based on number of visitors
        $jumlahPengunjung = isset($data['jumlah_pengunjung']) ? $data['jumlah_pengunjung'] : 1;
        $hargaPerOrang = $jenisTiket->harga;
        
        return $hargaPerOrang * $jumlahPengunjung;
    }

    /**
     * Calculate denda (fine) for parking tickets
     */
    public function hitungDenda(Transaksi $tiket)
    {
        // Only calculate denda for parking tickets (loket A)
        if ($tiket->loket !== 'A') {
            return 0;
        }

        $jenisTiket = $tiket->jenisTiket;
        
        // If no duration is set for the ticket type, no denda applies
        if (!$jenisTiket->durasi_jam) {
            return 0;
        }

        $durasiJam = $jenisTiket->durasi_jam;
        $jamMasuk = \Carbon\Carbon::parse($tiket->tanggal_masuk);
        $jamKeluar = now();
        $durasiAktual = $jamKeluar->diffInHours($jamMasuk);

        if ($durasiAktual > $durasiJam) {
            $jamLebih = ceil($durasiAktual - $durasiJam);
            return $jamLebih * 2000; // Rp 2.000 per jam
        }

        return 0;
    }
}