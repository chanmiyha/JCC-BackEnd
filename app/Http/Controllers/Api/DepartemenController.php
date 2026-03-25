<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Carbon\Carbon;
use App\Models\Departemen;
use Illuminate\Support\Facades\DB;

class DepartemenController extends Controller
{
    public function getAll(){
        $depts = Departemen::all();

        if(count($depts) > 0)
        {
            return response([
                'message' => 'Retrieve All Success',
                'data' => $depts
            ],200);
        }

        return response([
            'message' => 'Empty',
            'data' => null
        ],404);
    }

    public function show($id){
        $dept = DB::table('departemen')
                    ->select('departemen.*')
                    ->where('departemen.id_departemen', '=', $id)
                    ->first();

        if(!is_null($dept)){
            return response([
                'message' => 'Ambil Data Departemen Berhasil',
                'data' => $dept,
                'code' => 200
            ], 200);
        }

        return response([
            'message' => 'Departemen Tidak Ditemukan',
            'data' => null,
            'code' => 400
        ], 400);
    }

    public function store(Request $request)
    {
        $registrationData = $request->all();
        $validate = Validator::make($registrationData,
        [
            'nama_departemen' => 'required'
        ]);

        if($validate->fails())
        {
            return response(['message' => $validate->errors(), 'code' => 400], 400);
        }

        $dept = Departemen::create($registrationData);
        return response(
            [
                'message' => 'Tambah Data Departemen Berhasil',
                'departemen' => $dept,
                'code' => 200
            ], 200);
    }

    public function update(Request $request, $id)
    {
        $dept = Departemen::find($id);

        if(is_null($dept))
        {
            return response([
                'message' => 'Departemen Tidak Ditemukan',
                'data' => null,
                'code' => 404
            ], 404);
        }

        $updateData = $request->all();
        $validate = Validator::make($updateData,
        [
            'nama_departemen' => 'required'
        ]);

        if($validate->fails())
        {
            return response(
                [
                    'message' => $validate->errors(),
                    'code' => 400
                ], 400);
        }
        
        $dept->nama_departemen = $updateData['nama_departemen'];

        if($dept->save())
        {
            return response(
                [
                    'message' => 'Ubah Data Departemen Berhasil',
                    'data' => $dept,
                    'code' => 200
                ], 200);
        }

        return response(
            [
                'message' => 'Ubah Data Departemen Gagal',
                'data' => null,
                'code' => 400
            ], 400);
    }

    public function destroy($id)
    {
        $dept = Departemen::find($id);

        if(is_null($dept))
        {
            return response([
                'message' => 'Departemen Tidak Ditemukan',
                'data' => null
            ],404);
        }

        if($dept->delete())
        {
            return response([
                'message' => 'Hapus Data Departemen Berhasil',
                'data' => $dept
            ],200);
        }

        return response([
            'message' => 'Hapus Data Departemen Gagal',
            'data' => null
        ],400);
    }
    
}
