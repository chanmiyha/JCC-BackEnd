<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Carbon\Carbon;
use App\Models\HPP;
use Illuminate\Support\Facades\DB;

class HPPController extends Controller
{
    public function getAll(){
    $hpps = DB::table('hpp')
            ->join('supplier', 'supplier.id_supplier', '=', 'hpp.id_supplier')
            ->join('barang', 'barang.kode_barang', '=', 'hpp.kode_barang')
            ->select(
                'hpp.*',
                'barang.desc_barang',
                'supplier.nama_supplier'
            )
            ->get();

        if(count($hpps) > 0) {
            return response([
                'message' => 'Retrieve All Success',
                'data' => $hpps
            ],200);
        }

        return response([
            'message' => 'Empty',
            'data' => null
        ],404);
    }


    public function show($id){
        $hpp = DB::table('hpp')
                    ->join('barang', 'barang.kode_barang', '=', 'hpp.kode_barang')
                    ->join('supplier', 'supplier.id_supplier', '=', 'hpp.id_supplier')
                    ->select('supplier.nama_supplier','hpp.*')
                    ->where('hpp.id_hpp', '=', $id)
                    ->first();

        if(!is_null($hpp)){
            return response([
                'message' => 'Ambil Data HPP Berhasil',
                'data' => $hpp,
                'code' => 200
            ], 200);
        }

        return response([
            'message' => 'HPP Tidak Ditemukan',
            'data' => null,
            'code' => 400
        ], 400);
    }

    public function store(Request $request)
    {
        $registrationData = $request->all();
        $validate = Validator::make($registrationData,
        [
            'id_supplier' => 'required',
            'kode_barang' => 'required',
            'harga_barang' => 'required|numeric',
            'set_pcs' => 'required',
            'tgl_update_hpp' => 'required',
            'keterangan_hpp' => '',
        ]);

        if($validate->fails())
        {
            return response(['message' => $validate->errors(), 'code' => 400], 400);
        }

        $hpp = HPP::create($registrationData);
        return response(
            [
                'message' => 'Tambah Data HPP Berhasil',
                'hpp' => $hpp,
                'code' => 200
            ], 200);
    }

    public function update(Request $request, $id)
    {
        $hpp = HPP::find($id);

        if(is_null($pgw))
        {
            return response([
                'message' => 'HPP Tidak Ditemukan',
                'data' => null,
                'code' => 404
            ], 404);
        }

        $updateData = $request->all();
        $validate = Validator::make($updateData,
        [
            'id_supplier' => 'required',
            'kode_barang' => 'required',
            'harga_barang' => 'required|numeric',
            'set_pcs' => 'required',
            'tgl_update_hpp' => 'required',
            'keterangan_hpp' => '',
        ]);

        if($validate->fails())
        {
            return response(
                [
                    'message' => $validate->errors(),
                    'code' => 400
                ], 400);
        }
        
        $hpp->id_supplier = $updateData['id_supplier'];
        $hpp->kode_barang = $updateData['kode_barang'];
        $hpp->harga_barang = $updateData['harga_barang'];
        $hpp->set_pcs = $updateData['set_pcs'];
        $hpp->tgl_update_hpp = $updateData['tgl_update_hpp'];
        $hpp->keterangan_hpp = $updateData['keterangan_hpp'];

        if($hpp->save())
        {
            return response(
                [
                    'message' => 'Ubah Data HPP Berhasil',
                    'data' => $hpp,
                    'code' => 200
                ], 200);
        }

        return response(
            [
                'message' => 'Ubah Data HPP Gagal',
                'data' => null,
                'code' => 400
            ], 400);
    }

    public function destroy($id)
    {
        $hpp = HPP::find($id);

        if(is_null($hpp))
        {
            return response([
                'message' => 'HPP Tidak Ditemukan',
                'data' => null
            ],404);
        }

        if($hpp->delete())
        {
            return response([
                'message' => 'Hapus Data HPP Berhasil',
                'data' => $hpp
            ],200);
        }

        return response([
            'message' => 'Hapus Data HPP Gagal',
            'data' => null
        ],400);
    }

}
