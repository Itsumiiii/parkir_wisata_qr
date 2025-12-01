<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisTiket extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'jenis_tiket';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_jenis',
        'harga',
        'loket',
        'durasi_jam',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'harga' => 'decimal:2',
        'durasi_jam' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Relationship: Jenis Tiket has many Transactions
     */
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}