<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $from;
    protected $to;
    protected $loket;

    public function __construct($from, $to, $loket = null)
    {
        $this->from = $from;
        $this->to = $to;
        $this->loket = $loket;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Format dates properly for the query
        $from = \Carbon\Carbon::parse($this->from)->startOfDay();
        $to = \Carbon\Carbon::parse($this->to)->endOfDay();

        $query = Transaksi::with(['jenisTiket', 'userMasuk', 'userKeluar'])
            ->whereBetween('tanggal_masuk', [$from, $to]);

        if ($this->loket) {
            $query->where('loket', $this->loket);
        }

        // Execute the query and handle potential errors
        try {
            return $query->get();
        } catch (\Exception $e) {
            \Log::error('LaporanExport collection error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function headings(): array
    {
        return [
            'ID',
            'Kode Tiket',
            'Jenis Tiket',
            'Loket',
            'Harga',
            'Tanggal Masuk',
            'Tanggal Keluar',
            'Status',
            'Plat Nomor',
            'Nama Pengunjung',
            'Jumlah Pengunjung',
            'Denda',
            'Total Bayar',
            'Warga Lokal',
            'Petugas Masuk',
            'Petugas Keluar',
        ];
    }

    public function map($transaksi): array
    {
        return [
            $transaksi->id ?? '',
            $transaksi->kode_tiket ?? '',
            optional($transaksi->jenisTiket)->nama_jenis ?? '',
            $transaksi->loket ?? '',
            $transaksi->harga ?? 0,
            $transaksi->tanggal_masuk ? $transaksi->tanggal_masuk->format('Y-m-d H:i:s') : '',
            $transaksi->tanggal_keluar ? $transaksi->tanggal_keluar->format('Y-m-d H:i:s') : '',
            $transaksi->status ?? '',
            $transaksi->plat_nomor ?? '',
            $transaksi->nama_pengunjung ?? '',
            $transaksi->jumlah_pengunjung ?? 0,
            $transaksi->denda ?? 0,
            $transaksi->total_bayar ?? 0,
            $transaksi->is_warga_lokal ? 'Ya' : 'Tidak',
            optional($transaksi->userMasuk)->nama_lengkap ?? '',
            optional($transaksi->userKeluar)->nama_lengkap ?? '',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]] // Make the header row bold
        ];
    }
}