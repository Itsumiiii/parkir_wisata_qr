<?php

namespace App\Console\Commands;

use App\Models\Transaksi;
use Illuminate\Console\Command;

class SyncTiketPrices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tiket:sync-prices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sinkronisasi harga tiket dengan jumlah pengunjung';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai sinkronisasi harga tiket...');
        
        // Get all transactions
        $transaksis = Transaksi::with('jenisTiket')->get();
        $updated = 0;
        $skipped = 0;
        
        foreach ($transaksis as $transaksi) {
            // Skip if manual price was set
            if ($transaksi->harga_manual !== null) {
                $skipped++;
                continue;
            }
            
            // Skip if warga lokal (should be free)
            if ($transaksi->is_warga_lokal) {
                if ($transaksi->harga != 0) {
                    $oldHarga = $transaksi->harga;
                    $transaksi->harga = 0;
                    $transaksi->total_bayar = $transaksi->denda; // Only denda if any
                    $transaksi->save();
                    $this->line("Updated {$transaksi->kode_tiket}: Rp {$oldHarga} → Rp 0 (warga lokal)");
                    $updated++;
                }
                continue;
            }
            
            // Calculate correct price
            $jenisTiket = $transaksi->jenisTiket;
            if (!$jenisTiket) {
                $this->warn("Jenis tiket tidak ditemukan untuk {$transaksi->kode_tiket}");
                continue;
            }
            
            $jumlahPengunjung = $transaksi->jumlah_pengunjung ?? 1;
            $hargaBenar = $jenisTiket->harga * $jumlahPengunjung;
            
            // Update if different
            if ($transaksi->harga != $hargaBenar) {
                $oldHarga = $transaksi->harga;
                $transaksi->harga = $hargaBenar;
                $transaksi->total_bayar = $hargaBenar + $transaksi->denda;
                $transaksi->save();
                
                $this->line("Updated {$transaksi->kode_tiket}: Rp {$oldHarga} → Rp {$hargaBenar} ({$jumlahPengunjung} orang)");
                $updated++;
            }
        }
        
        $this->newLine();
        $this->info("Sinkronisasi selesai!");
        $this->info("Total tiket: " . $transaksis->count());
        $this->info("Diupdate: {$updated}");
        $this->info("Dilewati (manual price): {$skipped}");
        
        return Command::SUCCESS;
    }
}
