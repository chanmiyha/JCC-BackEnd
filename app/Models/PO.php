<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PO extends Model
{
    public $timestamps = false;
    protected $table = 'po_buyer';
    protected $primaryKey = 'id_po_buyer';
    
    protected $fillable = [
        'no_po_buyer','id_buyer', 'tgl_po_rilis', 'tgl_exfac_start','tgl_exfac_end', 
        'kode_hangtag', 'total_qty_po', 'total_cost_usd', 'status_po_buyer'
    ];
}
