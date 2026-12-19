<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisKopi extends Model
{
    protected $table = 'jenis_kopi';

    protected $fillable = ['kode', 'nama', 'deskripsi'];

    public function kopi()
    {
        return $this->hasMany(Kopi::class);
    }
}
