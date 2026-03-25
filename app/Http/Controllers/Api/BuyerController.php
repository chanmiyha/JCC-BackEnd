<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Carbon\Carbon;
use App\Models\Buyer;
use Illuminate\Support\Facades\DB;

class BuyerController extends Controller
{
    public function getAll(){
        $buyers = Buyer::all();

        if(count($buyers) > 0)
        {
            return response([
                'message' => 'Retrieve All Success',
                'data' => $buyers
            ],200);
        }

        return response([
            'message' => 'Empty',
            'data' => null
        ],404);
    }

    public function show($id){
        $buyer = DB::table('Buyer')
                    ->select('buyer.*')
                    ->where('buyer.id_buyer', '=', $id)
                    ->first();

        if(!is_null($buyer)){
            return response([
                'message' => 'Ambil Data Buyer Berhasil',
                'data' => $buyer,
                'code' => 200
            ], 200);
        }

        return response([
            'message' => 'Buyer Tidak Ditemukan',
            'data' => null,
            'code' => 400
        ], 400);
    }

    public function store(Request $request)
    {
        $registrationData = $request->all();
        $validate = Validator::make($registrationData,
        [
            'nama_buyer' => 'required'
        ]);

        if($validate->fails())
        {
            return response(['message' => $validate->errors(), 'code' => 400], 400);
        }

        $buyer = Buyer::create($registrationData);
        return response(
            [
                'message' => 'Tambah Data Buyer Berhasil',
                'buyer' => $buyer,
                'code' => 200
            ], 200);
    }

    public function update(Request $request, $id)
    {
        $buyer = Buyer::find($id);

        if(is_null($buyer))
        {
            return response([
                'message' => 'Buyer Tidak Ditemukan',
                'data' => null,
                'code' => 404
            ], 404);
        }

        $updateData = $request->all();
        $validate = Validator::make($updateData,
        [
            'nama_buyer' => 'required'
        ]);

        if($validate->fails())
        {
            return response(
                [
                    'message' => $validate->errors(),
                    'code' => 400
                ], 400);
        }
        
        $buyer->nama_buyer = $updateData['nama_buyer'];

        if($buyer->save())
        {
            return response(
                [
                    'message' => 'Ubah Data Buyer Berhasil',
                    'data' => $buyer,
                    'code' => 200
                ], 200);
        }

        return response(
            [
                'message' => 'Ubah Data Buyer Gagal',
                'data' => null,
                'code' => 400
            ], 400);
    }

    public function destroy($id)
    {
        $buyer = Buyer::find($id);

        if(is_null($buyer))
        {
            return response([
                'message' => 'Buyer Tidak Ditemukan',
                'data' => null
            ],404);
        }

        if($buyer->delete())
        {
            return response([
                'message' => 'Hapus Data Buyer Berhasil',
                'data' => $buyer
            ],200);
        }

        return response([
            'message' => 'Hapus Data Buyer Gagal',
            'data' => null
        ],400);
    }
}
