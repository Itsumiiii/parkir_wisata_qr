<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\JenisTiket;
use App\Models\User;
use App\Services\TiketService;
use App\Services\QRCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TiketController extends Controller
{
    protected $tiketService;
    protected $qrcodeService;

    public function __construct(TiketService $tiketService, QRCodeService $qrcodeService)
    {
        $this->tiketService = $tiketService;
        $this->qrcodeService = $qrcodeService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Transaksi::with(['jenisTiket', 'userMasuk', 'userKeluar']);

        // Filter by loket
        if ($request->filled('loket')) {
            $query->where('loket', $request->loket);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tanggal_masuk', [$request->from, $request->to]);
        }

        // Filter by search
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('kode_tiket', 'like', '%' . $request->search . '%')
                  ->orWhere('nama_pengunjung', 'like', '%' . $request->search . '%')
                  ->orWhere('plat_nomor', 'like', '%' . $request->search . '%');
            });
        }

        $perPage = $request->per_page ?? 15;
        $tickets = $query->orderBy('tanggal_masuk', 'desc')->paginate($perPage);

        return response()->json($tickets);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'loket' => 'required|in:A,B',
            'jenis_tiket_id' => 'required|exists:jenis_tiket,id',
            'plat_nomor' => 'nullable|string|max:20',
            'nama_pengunjung' => 'nullable|string|max:100',
            'jumlah_pengunjung' => 'nullable|integer|min:1',
            'harga_manual' => 'nullable|numeric|min:0',
            'is_warga_lokal' => 'boolean',
        ]);

        $user = $request->user();
        
        $data = [
            'loket' => $request->loket,
            'jenis_tiket_id' => $request->jenis_tiket_id,
            'plat_nomor' => $request->plat_nomor,
            'nama_pengunjung' => $request->nama_pengunjung,
            'jumlah_pengunjung' => $request->jumlah_pengunjung ?? 1,
            'harga_manual' => $request->harga_manual,
            'is_warga_lokal' => $request->is_warga_lokal ?? false,
            'user_masuk_id' => $user->id,
        ];

        $tiket = $this->tiketService->createTiket($data);

        return response()->json([
            'success' => true,
            'data' => $tiket
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $tiket = Transaksi::with(['jenisTiket', 'userMasuk', 'userKeluar'])->findOrFail($id);
        
        return response()->json($tiket);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'loket' => 'sometimes|required|in:A,B',
            'jenis_tiket_id' => 'sometimes|required|exists:jenis_tiket,id',
            'plat_nomor' => 'sometimes|nullable|string|max:20',
            'nama_pengunjung' => 'sometimes|nullable|string|max:100',
            'jumlah_pengunjung' => 'sometimes|nullable|integer|min:1',
            'harga_manual' => 'sometimes|nullable|numeric|min:0',
            'is_warga_lokal' => 'sometimes|boolean',
        ]);

        $tiket = Transaksi::findOrFail($id);
        
        $user = $request->user();
        
        // Only allow updates for tickets that haven't been exited
        if ($tiket->status !== 'aktif') {
            return response()->json([
                'message' => 'Cannot update ticket that has already exited'
            ], 400);
        }
        
        $data = $request->only([
            'plat_nomor',
            'nama_pengunjung',
            'jumlah_pengunjung',
            'harga_manual',
            'is_warga_lokal'
        ]);
        
        $tiket->update($data);
        
        $tiket->refresh();
        $tiket->load(['jenisTiket', 'userMasuk', 'userKeluar']);
        
        return response()->json([
            'success' => true,
            'data' => $tiket
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $tiket = Transaksi::findOrFail($id);
        
        // Cannot delete a ticket that has already been processed
        if ($tiket->status !== 'aktif') {
            return response()->json([
                'message' => 'Cannot delete ticket that has already exited'
            ], 400);
        }
        
        $tiket->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Ticket deleted successfully'
        ]);
    }
    
    /**
     * Get print data for a specific ticket
     */
    public function getPrintData($id)
    {
        $tiket = Transaksi::with(['jenisTiket', 'userMasuk'])->findOrFail($id);
        
        return response()->json([
            'tiket' => $tiket,
            'qr_code_url' => asset('storage/' . $tiket->qr_code_path)
        ]);
    }
}