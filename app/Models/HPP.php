<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HPP extends Model
{
    public $timestamps = false;
    protected $table = 'hpp';
    protected $primaryKey = 'id_hpp';
    
    protected $fillable = [
        'kode_barang','id_supplier', 'harga_barang', 'set_pcs',
        'tgl_update_hpp', 'keterangan_hpp', 
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'kode_barang', 'kode_barang');
    }
}
