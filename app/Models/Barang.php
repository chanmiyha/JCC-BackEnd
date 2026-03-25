<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    public $timestamps = false;
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';

    protected $fillable = [
        'id_kategori','kode_barang', 'desc_barang', 'ukuran_barang',
        'length_cm', 'length_inch', 'width_cm', 'width_inch', 'height_total_cm', 
        'height_total_inch', 'detail_ukuran', 'material_barang', 'warna_barang', 'foto_barang'
    ];
}
