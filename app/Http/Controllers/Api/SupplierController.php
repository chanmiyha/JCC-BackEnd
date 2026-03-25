<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Carbon\Carbon;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function getAll(){
        $supps = Supplier::all();

        if(count($supps) > 0)
        {
            return response([
                'message' => 'Retrieve All Success',
                'data' => $supps
            ],200);
        }

        return response([
            'message' => 'Empty',
            'data' => null
        ],404);
    }

    public function show($id){
        $supp = DB::table('supplier')
                    ->select('supplier.*')
                    ->where('supplier.id_supplier', '=', $id)
                    ->first();

        if(!is_null($supp)){
            return response([
                'message' => 'Ambil Data Supplier Berhasil',
                'data' => $supp,
                'code' => 200
            ], 200);
        }

        return response([
            'message' => 'Supplier Tidak Ditemukan',
            'data' => null,
            'code' => 400
        ], 400);
    }

    public function store(Request $request)
    {
        $registrationData = $request->all();
        $validate = Validator::make($registrationData,
        [
            'nama_supplier' => 'required',
            'no_telp_supplier' => 'required|max:13|regex:/(08)[0-9]/',
            'alamat_supplier' => 'required',
            'bank_supplier' => 'required',
            'no_rek_supplier' => 'required|numeric',
            'no_ktp_supplier' => 'required|numeric',
        ]);

        if($validate->fails())
        {
            return response(['message' => $validate->errors(), 'code' => 400], 400);
        }

        $supp = Supplier::create($registrationData);
        return response(
            [
                'message' => 'Tambah Data Supplier Berhasil',
                'supplier' => $supp,
                'code' => 200
            ], 200);
    }

    public function update(Request $request, $id)
    {
        $supp = Supplier::find($id);

        if(is_null($supp))
        {
            return response([
                'message' => 'Supplier Tidak Ditemukan',
                'data' => null,
                'code' => 404
            ], 404);
        }

        $updateData = $request->all();
        $validate = Validator::make($updateData,
        [
            'nama_supplier' => 'required',
            'no_telp_supplier' => 'required|max:13|regex:/(08)[0-9]/',
            'alamat_supplier' => 'required',
            'bank_supplier' => 'required',
            'no_rek_supplier' => 'required|numeric',
            'no_ktp_supplier' => 'required|numeric',
        ]);

        if($validate->fails())
        {
            return response(
                [
                    'message' => $validate->errors(),
                    'code' => 400
                ], 400);
        }
        
        $supp->nama_supplier = $updateData['nama_supplier'];
        $supp->no_telp_supplier = $updateData['no_telp_supplier'];
        $supp->alamat_supplier = $updateData['alamat_supplier'];
        $supp->bank_supplier = $updateData['bank_supplier'];
        $supp->no_rek_supplier = $updateData['no_rek_supplier'];
        $supp->no_ktp_supplier = $updateData['no_ktp_supplier'];

        if($supp->save())
        {
            return response(
                [
                    'message' => 'Ubah Data Supplier Berhasil',
                    'data' => $supp,
                    'code' => 200
                ], 200);
        }

        return response(
            [
                'message' => 'Ubah Data Supplier Gagal',
                'data' => null,
                'code' => 400
            ], 400);
    }

    public function destroy($id)
    {
        $supp = Supplier::find($id);

        if(is_null($supp))
        {
            return response([
                'message' => 'Supplier Tidak Ditemukan',
                'data' => null
            ],404);
        }

        if($supp->delete())
        {
            return response([
                'message' => 'Hapus Data Supplier Berhasil',
                'data' => $supp
            ],200);
        }

        return response([
            'message' => 'Hapus Data Supplier Gagal',
            'data' => null
        ],400);
    }
}
