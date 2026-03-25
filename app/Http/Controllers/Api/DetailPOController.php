<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Carbon\Carbon;
use App\Models\PO;

use App\Models\DetailPO;
use Illuminate\Support\Facades\DB;

class DetailPOController extends Controller
{
    public function getAll()
    {
        $detailpos = DetailPO::all();

        if(count($detailpos) > 0)
        {
            return response([
                'message' => 'Retrieve All Success',
                'data' => $detailpos
            ],200);
        }

        return response([
            'message' => 'Empty',
            'data' => null
        ],404);
    }

    public function show($id)
    {
        $detailpo = DB::table('detail_po_buyer')
                    ->select('detail_po_buyer.*')
                    ->where('detail_po_buyer.id_detailpo', '=', $id)
                    ->first();

        if(!is_null($detailpo)){
            return response([
                'message' => 'Ambil Data Detail PO Berhasil',
                'data' => $detailpo,
                'code' => 200
            ], 200);
        }

        return response([
            'message' => 'Detail PO Tidak Ditemukan',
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
            'no_po_buyer' => 'required',
            'qty_order' => 'required|numeric',
            'set_pcs' => 'required',
            'cost' => 'required|numeric',
            'keterangan_barang' => '',
            'distro' => '',
        ]);

        if($validate->fails())
        {
            return response(['message' => $validate->errors(), 'code' => 400], 400);
        }

        $detailpo = DetailPO::create($registrationData);
        return response(
            [
                'message' => 'Tambah Data Detail PO Berhasil',
                'detailpo' => $detailpo,
                'code' => 200
            ], 200);
    }

    public function update(Request $request, $id)
    {
        $detailpo = DetailPO::find($id);

        if(is_null($detailpo))
        {
            return response([
                'message' => 'Detail PO Tidak Ditemukan',
                'data' => null,
                'code' => 404
            ], 404);
        }

        $updateData = $request->all();
        $validate = Validator::make($updateData,
        [
            'kode_barang' => 'required',
            'no_po_buyer' => 'required',
            'qty_order' => 'required|numeric',
            'set_pcs' => 'required',
            'cost' => 'required|numeric',
            'keterangan_barang' => '',
            'distro' => '',
        ]);

        if($validate->fails())
        {
            return response(
                [
                    'message' => $validate->errors(),
                    'code' => 400
                ], 400);
        }
        
        $detailpo->kode_barang = $updateData['kode_barang'];
        $detailpo->no_po_buyer = $updateData['no_po_buyer'];
        $detailpo->qty_order = $updateData['qty_order'];
        $detailpo->set_pcs = $updateData['set_pcs'];
        $detailpo->cost = $updateData['cost'];
        $detailpo->keterangan_barang = $updateData['keterangan_barang'];
        $detailpo->distro = $updateData['distro'];

        if($detailpo->save())
        {
            return response(
                [
                    'message' => 'Ubah Data Detail PO Berhasil',
                    'data' => $detailpo,
                    'code' => 200
                ], 200);
        }

        return response(
            [
                'message' => 'Ubah Data Detail PO Gagal',
                'data' => null,
                'code' => 400
            ], 400);
    }

    public function destroy($id)
    {
        $detailpo = DetailPO::find($id);

        if(is_null($detailpo))
        {
            return response([
                'message' => 'Detail PO Tidak Ditemukan',
                'data' => null
            ],404);
        }

        if($detailpo->delete())
        {
            return response([
                'message' => 'Hapus Data Detail PO Berhasil',
                'data' => $detailpo
            ],200);
        }

        return response([
            'message' => 'Hapus Data Detail PO Gagal',
            'data' => null
        ],400);
    }

    public function showbyPO($id)
    {
        $detailpo = DB::table('detail_po_buyer')
                    ->select('detail_po_buyer.*')
                    ->where('detail_po_buyer.no_po_buyer', '=', $id)
                    ->get();

        if(!is_null($detailpo)){
            return response([
                'message' => 'Ambil Data Detail PO Berhasil',
                'data' => $detailpo,
                'code' => 200
            ], 200);
        }

        return response([
            'message' => 'Detail PO Tidak Ditemukan',
            'data' => null,
            'code' => 400
        ], 400);
    }
}
