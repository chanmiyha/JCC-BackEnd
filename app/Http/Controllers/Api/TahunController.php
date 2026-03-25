<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Illuminate\Support\Facades\DB;

class TahunController extends Controller
{
    public function getAll(){
        $tahun = DB::table('tahun')
                    ->select('tahun.*')
                    ->orderBy('id_tahun', 'desc')
                    ->get();

        if(count($tahun) > 0)
        {
            return response([
                'message' => 'Ambil Semua Data Tahun Berhasil',
                'data' => $tahun,
                'code' => 200
            ], 200);
        };

        return response([
            'message' => 'Data Kosong',
            'data' => null,
            'code' => 404
        ], 404);
    }
}
