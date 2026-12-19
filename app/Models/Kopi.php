<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kopi extends Model
{
    protected $table = 'kopi';

    protected $fillable = [
        'jenis_kopi_id', 'kode', 'nama', 'satuan', 'harga', 'stok', 'stok_minimum', 'keterangan',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'stok' => 'integer',
        'stok_minimum' => 'integer',
    ];

    public function jenisKopi()
    {
        return $this->belongsTo(JenisKopi::class);
    }

    public function stokMasuk()
    {
        return $this->hasMany(StokMasuk::class);
    }

    public function penjualanDetail()
    {
        return $this->hasMany(PenjualanDetail::class);
    }

    public function getStokMenipisAttribute(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }
}
