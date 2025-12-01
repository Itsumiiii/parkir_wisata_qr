<?php

namespace App\Console\Commands;

use App\Models\Transaksi;
use Illuminate\Console\Command;
use Carbon\Carbon;

class DebugPendapatan extends Command
{
    protected $signature = 'debug:pendapatan';
    protected $description = 'Debug pendapatan calculations';

    public function handle()
    {
        $this->info('=== DEBUG PENDAPATAN ===');
        $this->newLine();
        
        $today = Carbon::today();
        $thisMonth = Carbon::now()->month;
        $thisYear = Carbon::now()->year;
        
        $this->info("Today: {$today}");
        $this->info("Month: {$thisMonth}");
        $this->info("Year: {$thisYear}");
        $this->newLine();
        
        // Dashboard queries
        $this->info('=== DASHBOARD QUERIES ===');
        
        $pendapatanHariIni = Transaksi::whereDate('tanggal_masuk', $today)->sum('total_bayar');
        $tiketHariIni = Transaksi::whereDate('tanggal_masuk', $today)->count();
        
        $this->line("Pendapatan Hari Ini: Rp " . number_format($pendapatanHariIni, 0, ',', '.'));
        $this->line("Tiket Hari Ini: {$tiketHariIni}");
        $this->newLine();
        
        $pendapatanBulanIni = Transaksi::whereMonth('tanggal_masuk', $thisMonth)
            ->whereYear('tanggal_masuk', $thisYear)
            ->sum('total_bayar');
        $tiketBulanIni = Transaksi::whereMonth('tanggal_masuk', $thisMonth)
            ->whereYear('tanggal_masuk', $thisYear)
            ->count();
            
        $this->line("Pendapatan Bulan Ini: Rp " . number_format($pendapatanBulanIni, 0, ',', '.'));
        $this->line("Tiket Bulan Ini: {$tiketBulanIni}");
        $this->newLine();
        
        // Loket breakdown
        $loketA = Transaksi::where('loket', 'A')->whereDate('tanggal_masuk', $today)->sum('total_bayar');
        $loketB = Transaksi::where('loket', 'B')->whereDate('tanggal_masuk', $today)->sum('total_bayar');
        
        $this->line("Loket A (Hari Ini): Rp " . number_format($loketA, 0, ',', '.'));
        $this->line("Loket B (Hari Ini): Rp " . number_format($loketB, 0, ',', '.'));
        $this->line("Total A + B: Rp " . number_format($loketA + $loketB, 0, ',', '.'));
        $this->newLine();
        
        // Laporan query (01/11 - 30/11)
        $this->info('=== LAPORAN QUERY (01/11 - 30/11) ===');
        $from = Carbon::create($thisYear, $thisMonth, 1)->startOfDay();
        $to = Carbon::create($thisYear, $thisMonth, 30)->endOfDay();
        
        $this->line("From: {$from}");
        $this->line("To: {$to}");
        $this->newLine();
        
        $laporanTotal = Transaksi::whereBetween('tanggal_masuk', [$from, $to])->sum('total_bayar');
        $laporanTiket = Transaksi::whereBetween('tanggal_masuk', [$from, $to])->count();
        
        $this->line("Total Pendapatan: Rp " . number_format($laporanTotal, 0, ',', '.'));
        $this->line("Total Tiket: {$laporanTiket}");
        $this->newLine();
        
        // Show sample data
        $this->info('=== SAMPLE DATA (Last 5) ===');
        $samples = Transaksi::orderBy('tanggal_masuk', 'desc')->limit(5)->get();
        foreach ($samples as $t) {
            $this->line("{$t->kode_tiket} | {$t->tanggal_masuk} | Rp {$t->total_bayar} | {$t->loket}");
        }
        
        return Command::SUCCESS;
    }
}
