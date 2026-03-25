<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Carbon\Carbon;
use App\Models\POSupplier;
use Illuminate\Support\Facades\DB;

class POSupplierController extends Controller
{
    public function getAll()
    {
        $posupps = POSupplier::all();

        if(count($posupps) > 0)
        {
            return response([
                'message' => 'Retrieve All Success',
                'data' => $posupps
            ],200);
        }

        return response([
            'message' => 'Empty',
            'data' => null
        ],404);
    }

    public function show($id)
    {
        $posupp = DB::table('po_supplier')
                    ->join('supplier', 'barang.id_supplier', '=', 'po_supplier.id_supplier')
                    ->select('po_supplier.*')
                    ->where('po_supplier.id_po_supplier', '=', $id)
                    ->first();

        if(!is_null($posupp)){
            return response([
                'message' => 'Ambil Data PO Supplier Berhasil',
                'data' => $posupp,
                'code' => 200
            ], 200);
        }

        return response([
            'message' => 'PO Supplier Tidak Ditemukan',
            'data' => null,
            'code' => 400
        ], 400);
    }

    public function store(Request $request)
    {
        $registrationData = $request->all();
        $validate = Validator::make($registrationData,
        [
            'no_po_supplier' => 'required',
            'no_po_buyer' => 'required',
            'id_supplier' => 'required',
            'tgl_pembuatan_po' => 'required',
            'tgl_jadi_barang' => 'required',
            'deskripsi_po' => 'required',
            'ukuran_po_supplier' => 'required',
            'jumlah_po' => 'required|numeric',
            'harga_perunit_supplier' => 'required|numeric',
            'dp' => 'required|numeric',
            'status_po_supplier' => 'required',
        ]);

        if($validate->fails())
        {
            return response(['message' => $validate->errors(), 'code' => 400], 400);
        }

        $registrationData['pelunasan_po_supplier'] = $registrationData['total_harga'] - $registrationData['dp'];
        $registrationData['total_harga'] = $registrationData['harga_perunit_supplier'] * $registrationData['jumlah_po'];


        $posupp = POSupplier::create($registrationData);
        return response(
            [
                'message' => 'Tambah Data PO Suplier Berhasil',
                'po_suplier' => $posupp,
                'code' => 200
            ], 200);
    }

    public function update(Request $request, $id)
    {
        $posupp = POSupplier::find($id);

        if(is_null($posupp))
        {
            return response([
                'message' => 'PO Supplier Tidak Ditemukan',
                'data' => null,
                'code' => 404
            ], 404);
        }

        $updateData = $request->all();
        $validate = Validator::make($updateData,
        [
            'no_po_supplier' => 'required',
            'no_po_buyer' => 'required',
            'id_supplier' => 'required',
            'tgl_pembuatan_po' => 'required',
            'tgl_jadi_barang' => 'required',
            'deskripsi_po' => 'required',
            'ukuran_po_supplier' => 'required',
            'jumlah_po' => 'required|numeric',
            'harga_perunit_supplier' => 'required|numeric',
            'dp' => 'required|numeric',
            'status_po_supplier' => 'required',
        ]);

        if($validate->fails())
        {
            return response(
                [
                    'message' => $validate->errors(),
                    'code' => 400
                ], 400);
        }
        
        $posupp->no_po_supplier = $updateData['no_po_supplier'];
        $posupp->no_po_buyer = $updateData['no_po_buyer'];
        $posupp->id_supplier = $updateData['id_supplier'];
        $posupp->tgl_pembuatan_po = $updateData['tgl_pembuatan_po'];
        $posupp->tgl_jadi_barang = $updateData['tgl_jadi_barang'];
        $posupp->deskripsi_po = $updateData['deskripsi_po'];
        $posupp->ukuran_po_supplier = $updateData['ukuran_po_supplier'];
        $posupp->jumlah_po = $updateData['jumlah_po'];
        $posupp->harga_perunit_supplier = $updateData['harga_perunit_supplier'];
        $posupp->dp = $updateData['dp'];
        $posupp->status_po_supplier = $updateData['status_po_supplier'];

        $posupp->total_harga = $updateData['harga_perunit_supplier'] * $updateData['jumlah_po'];
        $posupp->pelunasan_po_supplier = $posupp->total_harga - $updateData['dp'];

        if($posupp->save())
        {
            return response(
                [
                    'message' => 'Ubah Data PO Supplier Berhasil',
                    'data' => $posupp,
                    'code' => 200
                ], 200);
        }

        return response(
            [
                'message' => 'Ubah Data PO Supplier Gagal',
                'data' => null,
                'code' => 400
            ], 400);
    }

    public function destroy($id)
    {
        $posupp = POSupplier::find($id);

        if(is_null($posupp))
        {
            return response([
                'message' => 'PO Supplier Tidak Ditemukan',
                'data' => null
            ],404);
        }

        if($posupp->delete())
        {
            return response([
                'message' => 'Hapus Data PO Supplier Berhasil',
                'data' => $posupp
            ],200);
        }

        return response([
            'message' => 'Hapus Data PO Supplier Gagal',
            'data' => null
        ],400);
    }
}
