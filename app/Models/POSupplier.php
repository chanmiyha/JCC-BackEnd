<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class POSupplier extends Model
{
    public $timestamps = false;
    protected $table = 'po_supplier';
    protected $primaryKey = 'id_po_supplier';
    
    protected $fillable = [
        'no_po_supplier','no_po_buyer', 'id_supplier', 'tgl_pembuatan_po','tgl_jadi_barang', 
        'deskripsi_po', 'ukuran_po_supplier', 'jumlah_po', 'harga_perunit_supplier', 'dp',
        'pelunasan_po_supplier', 'status_po_supplier'
    ];
}
