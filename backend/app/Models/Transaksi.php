<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Transaksi extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'transaksi';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'kode_tiket',
        'qr_code_path',
        'jenis_tiket_id',
        'user_masuk_id',
        'user_keluar_id',
        'loket',
        'harga',
        'tanggal_masuk',
        'tanggal_keluar',
        'status',
        'plat_nomor',
        'nama_pengunjung',
        'jumlah_pengunjung',
        'denda',
        'total_bayar',
        'is_warga_lokal',
        'harga_manual',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'harga' => 'decimal:2',
        'denda' => 'decimal:2',
        'total_bayar' => 'decimal:2',
        'harga_manual' => 'decimal:2',
        'jumlah_pengunjung' => 'integer',
        'tanggal_masuk' => 'datetime',
        'tanggal_keluar' => 'datetime',
        'is_warga_lokal' => 'boolean',
    ];

    /**
     * Relationship: Transaction belongs to a Jenis Tiket
     */
    public function jenisTiket()
    {
        return $this->belongsTo(JenisTiket::class);
    }

    /**
     * Relationship: Transaction belongs to a User (masuk)
     */
    public function userMasuk()
    {
        return $this->belongsTo(User::class, 'user_masuk_id');
    }

    /**
     * Relationship: Transaction belongs to a User (keluar)
     */
    public function userKeluar()
    {
        return $this->belongsTo(User::class, 'user_keluar_id');
    }

    /**
     * Relationship: Transaction has many Log Scans
     */
    public function logScans()
    {
        return $this->hasMany(LogScan::class);
    }

    /**
     * Calculate duration in hours
     */
    public function getDurasiJamAttribute()
    {
        if (!$this->tanggal_masuk) {
            return 0;
        }

        $endDate = $this->tanggal_keluar ?: now();
        return $this->tanggal_masuk->diffInHours($endDate);
    }

    /**
     * Scope to get active tickets (not yet exited)
     */
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    /**
     * Scope to filter by loket type
     */
    public function scopeLoket($query, $loket)
    {
        return $query->where('loket', $loket);
    }
}