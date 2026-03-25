<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Carbon\Carbon;
use App\Models\Barang;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function getAll(){
        $brgs = Barang::all();

        if(count($brgs) > 0)
        {
            return response([
                'message' => 'Retrieve All Success',
                'data' => $brgs
            ],200);
        }

        return response([
            'message' => 'Empty',
            'data' => null
        ],404);
    }

    public function show($id){
        $brg = DB::table('barang')
                    ->join('kategori', 'kategori.id_kategori', '=', 'barang.id_kategori')
                    ->select('kategori.*','barang.*')
                    ->where('barang.id_barang', '=', $id)
                    ->first();

        if(!is_null($brg)){
            return response([
                'message' => 'Ambil Data Barang Berhasil',
                'data' => $brg,
                'code' => 200
            ], 200);
        }

        return response([
            'message' => 'Barang Tidak Ditemukan',
            'data' => null,
            'code' => 400
        ], 400);
    }

    public function store(Request $request)
    {
        $registrationData = $request->all();

        $lengthInches = $registrationData['length_cm'] / 2.54;
        $widthInches = $registrationData['width_cm'] / 2.54;
        $heightInches = $registrationData['height_total_cm'] / 2.54;

        $registrationData['length_inch'] = $lengthInches;
        $registrationData['width_inch'] = $widthInches;
        $registrationData['height_total_inch'] = $heightInches;

        $validate = Validator::make($registrationData,
        [
            'id_kategori' => 'required',
            'kode_barang' => 'required',
            'desc_barang' => 'required',
            'ukuran_barang' => 'required',
            'length_cm' => 'required|numeric',
            'length_inch' => 'required|numeric',
            'width_cm' => 'required|numeric',
            'width_inch' => 'required|numeric',
            'height_total_cm' => 'required|numeric',
            'height_total_inch' => 'required|numeric',
            'detail_ukuran' => 'required',
            'material_barang' => 'required',
            'warna_barang' => 'required',
        ]);

        if($validate->fails())
        {
            return response(['message' => $validate->errors(), 'code' => 400], 400);
        }

        $brg = Barang::create($registrationData);
        return response(
            [
                'message' => 'Tambah Data Barang Berhasil',
                'barang' => $brg,
                'code' => 200
            ], 200);
    }

    public function update(Request $request, $id)
    {
        $brg = Barang::find($id);

        if(is_null($brg))
        {
            return response([
                'message' => 'Barang Tidak Ditemukan',
                'data' => null,
                'code' => 404
            ], 404);
        }

        $updateData = $request->all();

        $lengthInches = $updateData['length_cm'] / 2.54;
        $widthInches = $updateData['width_cm'] / 2.54;
        $heightInches = $updateData['height_total_cm'] / 2.54;

        $updateData['length_inch'] = $lengthInches;
        $updateData['width_inch'] = $widthInches;
        $updateData['height_total_inch'] = $heightInches;

        $validate = Validator::make($updateData,
        [
            'id_kategori' => 'required',
            'kode_barang' => 'required',
            'desc_barang' => 'required',
            'ukuran_barang' => 'required',
            'length_cm' => 'required|numeric',
            'length_inch' => 'required|numeric',
            'width_cm' => 'required|numeric',
            'width_inch' => 'required|numeric',
            'height_total_cm' => 'required|numeric',
            'height_total_inch' => 'required|numeric',
            'detail_ukuran' => 'required',
            'material_barang' => 'required',
            'warna_barang' => 'required',
        ]);

        if($validate->fails())
        {
            return response(
                [
                    'message' => $validate->errors(),
                    'code' => 400
                ], 400);
        }

        $brg->id_kategori = $updateData['id_kategori'];
        $brg->kode_barang = $updateData['kode_barang'];
        $brg->desc_barang = $updateData['desc_barang'];
        $brg->ukuran_barang = $updateData['ukuran_barang'];
        $brg->length_cm = $updateData['length_cm'];
        $brg->length_inch = $updateData['length_inch'];
        $brg->width_cm = $updateData['width_cm'];
        $brg->width_inch = $updateData['width_inch'];
        $brg->height_total_cm = $updateData['height_total_cm'];
        $brg->height_total_inch = $updateData['height_total_inch'];
        $brg->detail_ukuran = $updateData['detail_ukuran'];
        $brg->warna_barang = $updateData['warna_barang'];

        if($brg->save())
        {
            return response(
                [
                    'message' => 'Ubah Data Barang Berhasil',
                    'data' => $brg,
                    'code' => 200
                ], 200);
        }

        return response(
            [
                'message' => 'Ubah Data Barang Gagal',
                'data' => null,
                'code' => 400
            ], 400);
    }

    public function destroy($id)
    {
        $brg = Barang::find($id);

        if(is_null($brg))
        {
            return response([
                'message' => 'Barang Tidak Ditemukan',
                'data' => null
            ],404);
        }

        if($brg->delete())
        {
            return response([
                'message' => 'Hapus Data Barang Berhasil',
                'data' => $brg
            ],200);
        }

        return response([
            'message' => 'Hapus Data Barang Gagal',
            'data' => null
        ],400);
    }
}
