<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangImage extends Model
{
    protected $fillable = ['barang_id', 'path'];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
