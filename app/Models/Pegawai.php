<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    public $timestamps = false;
    protected $table = 'pegawai';
    protected $primaryKey = 'id_pegawai';
    
    protected $fillable = [
        'id_departemen','nama_pegawai', 'nik', 'email_pegawai','no_telp_pegawai', 'alamat_pegawai',
        'no_rek_pegawai', 'no_ktp_pegawai', 'tgl_lahir_pegawai'
    ];

    protected $hidden = [
        'password',
    ];
}
