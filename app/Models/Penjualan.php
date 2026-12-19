<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $fillable = [
        'no_transaksi', 'tanggal', 'user_id', 'nama_pelanggan', 'total_item',
        'grand_total', 'bayar', 'kembali', 'catatan',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'grand_total' => 'decimal:2',
        'bayar' => 'decimal:2',
        'kembali' => 'decimal:2',
    ];

    public function kasir()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detail()
    {
        return $this->hasMany(PenjualanDetail::class);
    }

    /**
     * Generate nomor transaksi: TRX-YYYYMMDD-0001
     */
    public static function generateNoTransaksi(): string
    {
        $prefix = 'TRX-' . now()->format('Ymd') . '-';
        $last = static::where('no_transaksi', 'like', $prefix . '%')
            ->orderByDesc('no_transaksi')
            ->value('no_transaksi');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }
}
