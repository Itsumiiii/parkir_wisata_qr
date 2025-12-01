<?php

namespace App\Http\Controllers;

use App\Models\LogScan;
use Illuminate\Http\Request;

class LogScanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = LogScan::with(['transaksi', 'user']);

        // Filter by ticket code
        if ($request->filled('kode_tiket')) {
            $query->whereHas('transaksi', function($q) use ($request) {
                $q->where('kode_tiket', $request->kode_tiket);
            });
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by scan type
        if ($request->filled('jenis_scan')) {
            $query->where('jenis_scan', $request->jenis_scan);
        }

        // Filter by date range
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('waktu_scan', [$request->from, $request->to]);
        }

        $perPage = $request->per_page ?? 15;
        $logs = $query->orderBy('waktu_scan', 'desc')->paginate($perPage);

        return response()->json($logs);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $log = LogScan::with(['transaksi', 'user'])->findOrFail($id);
        
        return response()->json($log);
    }
}