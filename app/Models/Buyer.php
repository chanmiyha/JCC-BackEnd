<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buyer extends Model
{
    public $timestamps = false;
    protected $table = 'buyer';
    protected $primaryKey = 'id_buyer';
    
    protected $fillable = [
        'nama_buyer'
    ];
}
