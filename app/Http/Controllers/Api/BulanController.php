<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Illuminate\Support\Facades\DB;

class BulanController extends Controller
{
    public function getAll(){
        $bulan = DB::table('bulan')
                    ->select('bulan.*')
                    ->get();

        if(count($bulan) > 0)
        {
            return response([
                'message' => 'Ambil Semua Data Bulan Berhasil',
                'data' => $bulan,
                'code' => 200
            ], 200);
        };

        return response([
            'message' => 'Data Kosong',
            'data' => null,
            'code' => 404
        ], 404);
    }

    public function show($id){
        $bulan = DB::table('bulan')
                    ->select('bulan.*')
                    ->where('bulan.id_bulan', '=', $id)
                    ->first();

        if(!is_null($bulan)){
            return response([
                'message' => 'Ambil Data Bulan Berhasil',
                'data' => $bulan,
                'code' => 200
            ], 200);
        }

        return response([
            'message' => 'Bulan Tidak Ditemukan',
            'data' => null,
            'code' => 400
        ], 400);
    }
}
