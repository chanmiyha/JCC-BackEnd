<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Carbon\Carbon;
use App\Models\Kategori;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    public function getAll(){
        $kategoris = Kategori::all();

        if(count($kategoris) > 0)
        {
            return response([
                'message' => 'Retrieve All Success',
                'data' => $kategoris
            ],200);
        }

        return response([
            'message' => 'Empty',
            'data' => null
        ],404);
    }

    public function show($id){
        $kategori = DB::table('kategori')
                    ->select('kategori.*')
                    ->where('kategori.id_kategori', '=', $id)
                    ->first();

        if(!is_null($kategori)){
            return response([
                'message' => 'Ambil Data Kategori Berhasil',
                'data' => $kategori,
                'code' => 200
            ], 200);
        }

        return response([
            'message' => 'Kategori Tidak Ditemukan',
            'data' => null,
            'code' => 400
        ], 400);
    }

    public function store(Request $request)
    {
        $registrationData = $request->all();
        $validate = Validator::make($registrationData,
        [
            'nama_kategori' => 'required'
        ]);

        if($validate->fails())
        {
            return response(['message' => $validate->errors(), 'code' => 400], 400);
        }

        $kategori = Kategori::create($registrationData);
        return response(
            [
                'message' => 'Tambah Data Kategori Berhasil',
                'kategori' => $kategori,
                'code' => 200
            ], 200);
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::find($id);

        if(is_null($kategori))
        {
            return response([
                'message' => 'Kategori Tidak Ditemukan',
                'data' => null,
                'code' => 404
            ], 404);
        }

        $updateData = $request->all();
        $validate = Validator::make($updateData,
        [
            'nama_kategori' => 'required'
        ]);

        if($validate->fails())
        {
            return response(
                [
                    'message' => $validate->errors(),
                    'code' => 400
                ], 400);
        }
        
        $kategori->nama_kategori = $updateData['nama_kategori'];

        if($kategori->save())
        {
            return response(
                [
                    'message' => 'Ubah Data Kategori Berhasil',
                    'data' => $kategori,
                    'code' => 200
                ], 200);
        }

        return response(
            [
                'message' => 'Ubah Data Kategori Gagal',
                'data' => null,
                'code' => 400
            ], 400);
    }

    public function destroy($id)
    {
        $kategori = Kategori::find($id);

        if(is_null($kategori))
        {
            return response([
                'message' => 'Kategori Tidak Ditemukan',
                'data' => null
            ],404);
        }

        if($kategori->delete())
        {
            return response([
                'message' => 'Hapus Data Kategori Berhasil',
                'data' => $kategori
            ],200);
        }

        return response([
            'message' => 'Hapus Data Kategori Gagal',
            'data' => null
        ],400);
    }
}
