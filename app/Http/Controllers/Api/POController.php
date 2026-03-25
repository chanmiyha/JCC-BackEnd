<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Carbon\Carbon;
use App\Models\PO;
use App\Models\DetailPO;

use Illuminate\Support\Facades\DB;

class POController extends Controller
{
    public function getAll()
    {
        $pos = PO::all();

        if(count($pos) > 0)
        {
            return response([
                'message' => 'Retrieve All Success',
                'data' => $pos
            ],200);
        }

        return response([
            'message' => 'Empty',
            'data' => null
        ],404);
    }

    public function show($id)
    {
        $po = DB::table('po')
                    ->join('buyer', 'buyer.id_buyer', '=', 'po.id_buyer')
                    ->select('buyer.*','po.*')
                    ->where('po.id_po', '=', $id)
                    ->first();

        if(!is_null($po)){
            return response([
                'message' => 'Ambil Data PO Berhasil',
                'data' => $po,
                'code' => 200
            ], 200);
        }

        return response([
            'message' => 'PO Tidak Ditemukan',
            'data' => null,
            'code' => 400
        ], 400);
    }

    public function store(Request $request)
    {
        $registrationData = $request->all();
        $validate = Validator::make($registrationData,
        [
            'no_po_buyer' => 'required',
            'id_buyer' => 'required',
            'tgl_po_rilis' => 'required',
            'tgl_exfac_start' => 'required',
            'tgl_exfac_end' => 'required',
            'kode_hangtag' => '',
            'total_qty_po' => 'required|numeric',
            'total_cost_usd' => 'required',
            'status_po_buyer' => 'required',
        ]);

        if($validate->fails())
        {
            return response(['message' => $validate->errors(), 'code' => 400], 400);
        }

        $po = PO::create($registrationData);
        return response(
            [
                'message' => 'Tambah Data PO Berhasil',
                'po' => $po,
                'code' => 200
            ], 200);
    }

    public function update(Request $request, $id)
    {
        $po = PO::find($id);

        if(is_null($po))
        {
            return response([
                'message' => 'PO Tidak Ditemukan',
                'data' => null,
                'code' => 404
            ], 404);
        }

        $updateData = $request->all();
        $validate = Validator::make($updateData,
        [
            'no_po_buyer' => 'required',
            'id_buyer' => 'required',
            'tgl_po_rilis' => 'required',
            'tgl_exfac_start' => 'required',
            'tgl_exfac_end' => 'required',
            'kode_hangtag' => '',
            'total_qty_po' => 'required|numeric',
            'total_cost_usd' => 'required',
            'status_po_buyer' => 'required',
        ]);

        if($validate->fails())
        {
            return response(
                [
                    'message' => $validate->errors(),
                    'code' => 400
                ], 400);
        }
        
        $po->no_po_buyer = $updateData['no_po_buyer'];
        $po->id_buyer = $updateData['id_buyer'];
        $po->tgl_po_rilis = $updateData['tgl_po_rilis'];
        $po->tgl_exfac_start = $updateData['tgl_exfac_start'];
        $po->tgl_exfac_end = $updateData['tgl_exfac_end'];
        $po->kode_hangtag = $updateData['kode_hangtag'];
        $po->total_qty_po = $updateData['total_qty_po'];
        $po->total_cost_usd = $updateData['total_cost_usd'];
        $po->status_po_buyer = $updateData['status_po_buyer'];

        if($po->save())
        {
            return response(
                [
                    'message' => 'Ubah Data PO Berhasil',
                    'data' => $po,
                    'code' => 200
                ], 200);
        }

        return response(
            [
                'message' => 'Ubah Data PO Gagal',
                'data' => null,
                'code' => 400
            ], 400);
    }

    public function destroy($id)
    {
        $po = PO::find($id);

        if(is_null($po))
        {
            return response([
                'message' => 'PO Tidak Ditemukan',
                'data' => null
            ],404);
        }

        if($po->delete())
        {
            return response([
                'message' => 'Hapus Data PO Berhasil',
                'data' => $po
            ],200);
        }

        return response([
            'message' => 'Hapus Data PO Gagal',
            'data' => null
        ],400);
    }

    public function postBySearchData(Request $request) 
    {
        $getData = $request->all();
        $validate = Validator::make($getData,
        [
            'id_bulan' => 'required',
            'nama_tahun' => 'required',
            'id_buyer' => 'required',
        ]);

        if($validate->fails())
        {
            return response(['message' => $validate->errors(), 'code' => 400], 400);
        }

        $pos =  DB::table('po_buyer')
                ->join('buyer', 'buyer.id_buyer', '=', 'po_buyer.id_buyer')
                ->join('detail_po_buyer', 'detail_po_buyer.no_po_buyer', '=', 'po_buyer.no_po_buyer')
                ->select('buyer.*','po_buyer.*', 'detail_po_buyer.*')
                ->whereMonth('po_buyer.tgl_po_rilis', $getData['id_bulan'])
                ->whereYear('po_buyer.tgl_po_rilis', $getData['nama_tahun'])
                ->get();

        if(count($pos) > 0)
        {
            return response([
                'message' => 'Ambil Semua Data PO Buyer Berhasil',
                'data' => $pos,
                'code' => 200
            ], 200);
        };

        return response([
            'message' => 'Data Kosong',
            'data' => null,
            'code' => 404
        ], 404);
    }
}
