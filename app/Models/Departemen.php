<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departemen extends Model
{
    public $timestamps = false;
    protected $table = 'departemen';
    protected $primaryKey = 'id_departemen';
    
    protected $fillable = [
        'nama_departemen'
    ];
}
