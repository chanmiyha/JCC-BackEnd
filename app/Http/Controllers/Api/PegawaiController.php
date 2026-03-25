<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Carbon\Carbon;
use App\Models\Pegawai;
use Illuminate\Support\Facades\DB;

class PegawaiController extends Controller
{
    public function getAll(){
        $pgws = Pegawai::all();

        if(count($pgws) > 0)
        {
            return response([
                'message' => 'Retrieve All Success',
                'data' => $pgws
            ],200);
        }

        return response([
            'message' => 'Empty',
            'data' => null
        ],404);
    }

    public function show($id){
        $pgw = DB::table('pegawai')
                    ->join('departemen', 'departemen.id_departemen', '=', 'pegawai.id_departemen')
                    ->select('departemen.*','pegawai.*')
                    ->where('pegawai.id_pegawai', '=', $id)
                    ->first();

        if(!is_null($pgw)){
            return response([
                'message' => 'Ambil Data Pegawai Berhasil',
                'data' => $pgw,
                'code' => 200
            ], 200);
        }

        return response([
            'message' => 'Pegawai Tidak Ditemukan',
            'data' => null,
            'code' => 400
        ], 400);
    }

    public function store(Request $request)
    {
        $registrationData = $request->all();
        $validate = Validator::make($registrationData,
        [
            'id_departemen' => 'required',
            'nama_pegawai' => 'required|alpha',
            'nik' => 'required|numeric',
            'no_telp_pegawai' => 'required|max:13|regex:/(08)[0-9]/',
            'alamat_pegawai' => 'required',
            'no_rek_pegawai' => 'required|numeric',
            'no_ktp_pegawai' => 'required|numeric',
            'tgl_lahir_pegawai' => 'required',
        ]);

        if($validate->fails())
        {
            return response(['message' => $validate->errors(), 'code' => 400], 400);
        }

        $pgw = Pegawai::create($registrationData);
        return response(
            [
                'message' => 'Tambah Data Pegawai Berhasil',
                'pegawai' => $pgw,
                'code' => 200
            ], 200);
    }

    public function update(Request $request, $id)
    {
        $pgw = Pegawai::find($id);

        if(is_null($pgw))
        {
            return response([
                'message' => 'Pegawai Tidak Ditemukan',
                'data' => null,
                'code' => 404
            ], 404);
        }

        $updateData = $request->all();
        $validate = Validator::make($updateData,
        [
            'id_departemen' => 'required',
            'nama_pegawai' => 'required|alpha',
            'nik' => 'required|numeric',
            'no_telp_pegawai' => 'required|max:13|regex:/(08)[0-9]/',
            'alamat_pegawai' => 'required',
            'no_rek_pegawai' => 'required|numeric',
            'no_ktp_pegawai' => 'required|numeric',
            'tgl_lahir_pegawai' => 'required|date_format:d-m-Y',
        ]);

        if($validate->fails())
        {
            return response(
                [
                    'message' => $validate->errors(),
                    'code' => 400
                ], 400);
        }
        
        $pgw->id_departemen = $updateData['id_departemen'];
        $pgw->nama_pegawai = $updateData['nama_pegawai'];
        $pgw->nik = $updateData['nik'];
        $pgw->no_telp_pegawai = $updateData['no_telp_pegawai'];
        $pgw->alamat_pegawai = $updateData['alamat_pegawai'];
        $pgw->no_rek_pegawai = $updateData['no_rek_pegawai'];
        $pgw->no_ktp_pegawai = $updateData['no_ktp_pegawai'];
        $pgw->tgl_lahir_pegawai = $updateData['tgl_lahir_pegawai'];

        if($pgw->save())
        {
            return response(
                [
                    'message' => 'Ubah Data Pegawai Berhasil',
                    'data' => $pgw,
                    'code' => 200
                ], 200);
        }

        return response(
            [
                'message' => 'Ubah Data Pegawai Gagal',
                'data' => null,
                'code' => 400
            ], 400);
    }

    public function destroy($id)
    {
        $pgw = Pegawai::find($id);

        if(is_null($pgw))
        {
            return response([
                'message' => 'Pegawai Tidak Ditemukan',
                'data' => null
            ],404);
        }

        if($pgw->delete())
        {
            return response([
                'message' => 'Hapus Data Pegawai Berhasil',
                'data' => $pgw
            ],200);
        }

        return response([
            'message' => 'Hapus Data Pegawai Gagal',
            'data' => null
        ],400);
    }
}
