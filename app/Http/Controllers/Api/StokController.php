<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Carbon\Carbon;
use App\Models\Stok;
use Illuminate\Support\Facades\DB;

class StokController extends Controller
{
    public function getAll(){
        $stoks = DB::table('stok')
                ->join('barang', 'barang.kode_barang', '=', 'stok.kode_barang')
                ->select(
                    'stok.*',
                    'barang.desc_barang',
                )
                ->get();

        if(count($stoks) > 0)
        {
            return response([
                'message' => 'Retrieve All Success',
                'data' => $stoks
            ],200);
        }

        return response([
            'message' => 'Empty',
            'data' => null
        ],404);
    }

    public function show($id){
        $stok = DB::table('stok')
                    ->join('barang', 'barang.kode_barang', '=', 'stok.kode_barang')
                    ->select('stok.*')
                    ->where('stok.id_stok', '=', $id)
                    ->first();

        if(!is_null($stok)){
            return response([
                'message' => 'Ambil Data Stok Berhasil',
                'data' => $stok,
                'code' => 200
            ], 200);
        }

        return response([
            'message' => 'Stok Tidak Ditemukan',
            'data' => null,
            'code' => 400
        ], 400);
    }

    public function store(Request $request)
    {
        $registrationData = $request->all();
        $validate = Validator::make($registrationData,
        [
            'kode_barang' => 'required',
            'jml_barang' => 'required|numeric',
            'set_pcs' => 'required|alpha',
            'tgl_update' => 'required',
            'keterangan_stok' => '',
        ]);

        if($validate->fails())
        {
            return response(['message' => $validate->errors(), 'code' => 400], 400);
        }

        $stok = Stok::create($registrationData);
        return response(
            [
                'message' => 'Tambah Data Stok Berhasil',
                'stok' => $stok,
                'code' => 200
            ], 200);
    }

    public function update(Request $request, $id)
    {
        $stok = Stok::find($id);

        if(is_null($stok))
        {
            return response([
                'message' => 'Stok Tidak Ditemukan',
                'data' => null,
                'code' => 404
            ], 404);
        }

        $updateData = $request->all();
        $validate = Validator::make($updateData,
        [
            'kode_barang' => 'required',
            'jml_barang' => 'required|numeric',
            'set_pcs' => 'required|alpha',
            'tgl_update' => 'required',
            'keterangan_stok' => '',
        ]);

        if($validate->fails())
        {
            return response(
                [
                    'message' => $validate->errors(),
                    'code' => 400
                ], 400);
        }
        
        $stok->kode_barang = $updateData['kode_barang'];
        $stok->jml_barang = $updateData['jml_barang'];
        $stok->set_pcs = $updateData['set_pcs'];
        $stok->tgl_update = $updateData['tgl_update'];
        $stok->keterangan_stok = $updateData['keterangan_stok'];

        if($stok->save())
        {
            return response(
                [
                    'message' => 'Ubah Data Stok Berhasil',
                    'data' => $stok,
                    'code' => 200
                ], 200);
        }

        return response(
            [
                'message' => 'Ubah Data Stok Gagal',
                'data' => null,
                'code' => 400
            ], 400);
    }

    public function destroy($id)
    {
        $stok = Stok::find($id);

        if(is_null($stok))
        {
            return response([
                'message' => 'Stok Tidak Ditemukan',
                'data' => null
            ],404);
        }

        if($stok->delete())
        {
            return response([
                'message' => 'Hapus Data Stok Berhasil',
                'data' => $stok
            ],200);
        }

        return response([
            'message' => 'Hapus Data Stok Gagal',
            'data' => null
        ],400);
    }
}
