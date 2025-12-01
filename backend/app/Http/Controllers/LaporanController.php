<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Services\LaporanService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport;

class LaporanController extends Controller
{
    protected $laporanService;

    public function __construct(LaporanService $laporanService)
    {
        $this->laporanService = $laporanService;
    }

    /**
     * Get financial report
     */
    public function pendapatan(Request $request)
    {
        $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after_or_equal:from',
            'loket' => 'nullable|in:A,B'
        ]);

        $from = $request->from;
        $to = $request->to;
        $loket = $request->loket;

        $report = $this->laporanService->getPendapatanReport($from, $to, $loket);

        return response()->json($report);
    }

    /**
     * Get chart data
     */
    public function chartData(Request $request)
    {
        $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after_or_equal:from',
            'loket' => 'nullable|in:A,B'
        ]);

        $from = $request->from;
        $to = $request->to;
        $loket = $request->loket;

        $chartData = $this->laporanService->getChartData($from, $to, $loket);

        return response()->json($chartData);
    }

    /**
     * Export report
     */
    public function export(Request $request)
    {
        try {
            $request->validate([
                'from' => 'required|date',
                'to' => 'required|date|after_or_equal:from',
                'loket' => 'nullable|in:A,B',
                'format' => 'nullable|in:excel,csv'
            ]);

            $from = $request->from;
            $to = $request->to;
            $loket = $request->loket;
            $format = $request->format ?? 'excel';

            $filename = "laporan_{$from}_to_{$to}." . ($format === 'csv' ? 'csv' : 'xlsx');
            
            return Excel::download(
                new LaporanExport($from, $to, $loket), 
                $filename, 
                $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX
            );
        } catch (\Exception $e) {
            \Log::error('Export error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengekspor laporan: ' . $e->getMessage()
            ], 500);
        }
    }
}