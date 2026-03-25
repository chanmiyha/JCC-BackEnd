<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    public $timestamps = false;
    protected $table = 'supplier';
    protected $primaryKey = 'id_supplier';

    protected $fillable = [
        'nama_supplier','no_telp_supplier', 'alamat_supplier', 'bank_supplier',
        'no_rek_supplier',  'no_ktp_supplier'
    ];
}
