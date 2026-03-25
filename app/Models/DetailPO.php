<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPO extends Model
{
    public $timestamps = false;
    protected $table = 'detail_po_buyer';
    protected $primaryKey = 'id_detailpo';
    
    protected $fillable = [
        'kode_barang','no_po_buyer','set_pcs', 'distro', 'qty_order', 'cost', 'keterangan_barang'
    ];
}
