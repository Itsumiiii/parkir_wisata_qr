<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResetData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:reset-data {--force : Force the operation to run when in production}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menghapus semua data transaksi dan log scan';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->confirm('APAKAH ANDA YAKIN? Ini akan menghapus SEMUA data transaksi dan log scan. Data tidak bisa dikembalikan!')) {
            $this->info('Operasi dibatalkan.');
            return;
        }

        $this->info('Menghapus data...');

        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            
            DB::table('log_scan')->truncate();
            $this->info('Tabel log_scan berhasil dikosongkan.');
            
            DB::table('transaksi')->truncate();
            $this->info('Tabel transaksi berhasil dikosongkan.');
            
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            
            $this->newLine();
            $this->info('✅ SEMUA DATA TRANSAKSI BERHASIL DIHAPUS!');
            $this->info('Silakan refresh dashboard Anda.');
            
        } catch (\Exception $e) {
            $this->error('Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
