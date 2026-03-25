<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stok extends Model
{
    public $timestamps = false;
    protected $table = 'stok';
    protected $primaryKey = 'id_stok';
    
    protected $fillable = [
        'kode_barang','jml_barang', 'set_pcs', 'tgl_update','keterangan_stok'
    ];
}
