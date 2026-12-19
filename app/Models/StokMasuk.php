<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokMasuk extends Model
{
    protected $table = 'stok_masuk';

    protected $fillable = ['kopi_id', 'user_id', 'tanggal', 'qty', 'keterangan'];

    protected $casts = ['tanggal' => 'date'];

    public function kopi()
    {
        return $this->belongsTo(Kopi::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
