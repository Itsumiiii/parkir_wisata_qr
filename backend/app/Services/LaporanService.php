<?php

namespace App\Services;

use App\Models\Transaksi;
use Carbon\Carbon;

class LaporanService
{
    /**
     * Get financial report
     */
    public function getPendapatanReport($from, $to, $loket = null)
    {
        // Base query for filtering
        $baseQuery = function() use ($from, $to, $loket) {
            $query = Transaksi::whereBetween('tanggal_masuk', [$from, $to]);
            if ($loket) {
                $query->where('loket', $loket);
            }
            return $query;
        };

        // Total pendapatan
        $totalPendapatan = $baseQuery()->sum('total_bayar');

        // Total tiket
        $totalTiket = $baseQuery()->count();

        // Tiket warga lokal - use separate query
        $tiketWargaLokal = $baseQuery()->where('is_warga_lokal', true)->count();

        // Pendapatan per loket
        $pendapatanPerLoket = Transaksi::select('loket', \DB::raw('SUM(total_bayar) as total'), \DB::raw('COUNT(*) as count'))
            ->whereBetween('tanggal_masuk', [$from, $to])
            ->when($loket, function($q) use ($loket) {
                return $q->where('loket', $loket);
            })
            ->groupBy('loket')
            ->get();

        // Detail transaksi
        $detail = $baseQuery()->with(['jenisTiket', 'userMasuk'])
            ->orderBy('tanggal_masuk', 'desc')
            ->get();

        return [
            'summary' => [
                'total_pendapatan' => $totalPendapatan ?? 0,
                'total_tiket' => $totalTiket,
                'tiket_warga_lokal' => $tiketWargaLokal,
                'pendapatan_per_loket' => $pendapatanPerLoket,
            ],
            'detail' => $detail
        ];
    }

    /**
     * Get chart data for reporting
     */
    public function getChartData($from, $to, $loket = null)
    {
        // Convert to Carbon instances for easier manipulation
        $startDate = Carbon::parse($from);
        $endDate = Carbon::parse($to);

        // Determine the interval based on the date range
        $daysDiff = $startDate->diffInDays($endDate);

        if ($daysDiff <= 31) {
            // Daily data for up to 31 days
            return $this->getDailyChartData($startDate, $endDate, $loket);
        } elseif ($daysDiff <= 365) {
            // Monthly data for up to 1 year
            return $this->getMonthlyChartData($startDate, $endDate, $loket);
        } else {
            // Yearly data for more than 1 year
            return $this->getYearlyChartData($startDate, $endDate, $loket);
        }
    }

    /**
     * Get daily chart data
     */
    private function getDailyChartData($startDate, $endDate, $loket = null)
    {
        $dates = [];
        $currentDate = clone $startDate;
        
        while ($currentDate <= $endDate) {
            $dates[] = $currentDate->format('Y-m-d');
            $currentDate->addDay();
        }

        $data = Transaksi::select(
                \DB::raw('DATE(tanggal_masuk) as date'),
                \DB::raw('SUM(total_bayar) as total')
            )
            ->whereBetween('tanggal_masuk', [$startDate, $endDate])
            ->when($loket, function($q) use ($loket) {
                return $q->where('loket', $loket);
            })
            ->groupBy(\DB::raw('DATE(tanggal_masuk)'))
            ->orderBy('date')
            ->pluck('total', 'date')
            ->toArray();

        $chartData = [
            'labels' => $dates,
            'datasets' => [
                [
                    'label' => 'Pendapatan Harian',
                    'data' => array_map(function($date) use ($data) {
                        return $data[$date] ?? 0;
                    }, $dates),
                    'backgroundColor' => 'rgba(54, 162, 235, 0.2)',
                    'borderColor' => 'rgba(54, 162, 235, 1)',
                    'borderWidth' => 1,
                ]
            ]
        ];

        return $chartData;
    }

    /**
     * Get monthly chart data
     */
    private function getMonthlyChartData($startDate, $endDate, $loket = null)
    {
        $months = [];
        $currentDate = Carbon::create($startDate->year, $startDate->month, 1);
        $endMonth = Carbon::create($endDate->year, $endDate->month, 1);
        
        while ($currentDate <= $endMonth) {
            $months[] = $currentDate->format('Y-m');
            $currentDate->addMonth();
        }

        $data = Transaksi::select(
                \DB::raw('DATE_FORMAT(tanggal_masuk, "%Y-%m") as month'),
                \DB::raw('SUM(total_bayar) as total')
            )
            ->whereBetween('tanggal_masuk', [$startDate, $endDate])
            ->when($loket, function($q) use ($loket) {
                return $q->where('loket', $loket);
            })
            ->groupBy(\DB::raw('DATE_FORMAT(tanggal_masuk, "%Y-%m")'))
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $chartData = [
            'labels' => $months,
            'datasets' => [
                [
                    'label' => 'Pendapatan Bulanan',
                    'data' => array_map(function($month) use ($data) {
                        return $data[$month] ?? 0;
                    }, $months),
                    'backgroundColor' => 'rgba(75, 192, 192, 0.2)',
                    'borderColor' => 'rgba(75, 192, 192, 1)',
                    'borderWidth' => 1,
                ]
            ]
        ];

        return $chartData;
    }

    /**
     * Get yearly chart data
     */
    private function getYearlyChartData($startDate, $endDate, $loket = null)
    {
        $years = [];
        for ($year = $startDate->year; $year <= $endDate->year; $year++) {
            $years[] = $year;
        }

        $data = Transaksi::select(
                \DB::raw('YEAR(tanggal_masuk) as year'),
                \DB::raw('SUM(total_bayar) as total')
            )
            ->whereBetween('tanggal_masuk', [$startDate, $endDate])
            ->when($loket, function($q) use ($loket) {
                return $q->where('loket', $loket);
            })
            ->groupBy(\DB::raw('YEAR(tanggal_masuk)'))
            ->orderBy('year')
            ->pluck('total', 'year')
            ->toArray();

        $chartData = [
            'labels' => $years,
            'datasets' => [
                [
                    'label' => 'Pendapatan Tahunan',
                    'data' => array_map(function($year) use ($data) {
                        return $data[$year] ?? 0;
                    }, $years),
                    'backgroundColor' => 'rgba(153, 102, 255, 0.2)',
                    'borderColor' => 'rgba(153, 102, 255, 1)',
                    'borderWidth' => 1,
                ]
            ]
        ];

        return $chartData;
    }
}