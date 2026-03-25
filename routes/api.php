<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

/*Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
*/

Route::post('login', 'App\Http\Controllers\Api\AuthController@login');
Route::post('logout', 'App\Http\Controllers\Api\AuthController@logout');


//CRUD DEPARTEMEN
Route::get('departemen', 'App\Http\Controllers\Api\DepartemenController@getAll');
Route::get('departemen/{id}', 'App\Http\Controllers\Api\DepartemenController@show');
Route::post('departemen', 'App\Http\Controllers\Api\DepartemenController@store');
Route::put('departemen/{id}', 'App\Http\Controllers\Api\DepartemenController@update');
Route::delete('departemen/{id}', 'App\Http\Controllers\Api\DepartemenControllerController@destroy');

//CRUD KATEGORI BARANG
Route::get('kategori', 'App\Http\Controllers\Api\KategoriController@getAll');
Route::get('kategori/{id}', 'App\Http\Controllers\Api\KategoriController@show');
Route::post('kategori', 'App\Http\Controllers\Api\KategoriController@store');
Route::put('kategori/{id}', 'App\Http\Controllers\Api\KategoriController@update');
Route::delete('kategori/{id}', 'App\Http\Controllers\Api\KategoriController@destroy');

//CRUD BUYER
Route::get('buyer', 'App\Http\Controllers\Api\BuyerController@getAll');
Route::get('buyer/{id}', 'App\Http\Controllers\Api\BuyerController@show');
Route::post('buyer', 'App\Http\Controllers\Api\BuyerController@store');
Route::put('buyer/{id}', 'App\Http\Controllers\Api\BuyerController@update');
Route::delete('buyer/{id}', 'App\Http\Controllers\Api\BuyerControllerController@destroy');

//CRUD PEGAWAI
Route::get('pegawai', 'App\Http\Controllers\Api\PegawaiController@getAll');
Route::get('pegawai/{id}', 'App\Http\Controllers\Api\PegawaiController@show');
Route::post('pegawai', 'App\Http\Controllers\Api\PegawaiController@store');
Route::put('pegawai/{id}', 'App\Http\Controllers\Api\PegawaiController@update');
Route::delete('pegawai/{id}', 'App\Http\Controllers\Api\PegawaiControllerController@destroy');

//CRUD SUPPLIER
Route::get('supplier', 'App\Http\Controllers\Api\SupplierController@getAll');
Route::get('supplier/{id}', 'App\Http\Controllers\Api\SupplierController@show');
Route::post('supplier', 'App\Http\Controllers\Api\SupplierController@store');
Route::put('supplier/{id}', 'App\Http\Controllers\Api\SupplierController@update');
Route::delete('supplier/{id}', 'App\Http\Controllers\Api\SupplierControllerController@destroy');

//CRUD BARANG
Route::get('barang', 'App\Http\Controllers\Api\BarangController@getAll');
Route::get('barang/{id}', 'App\Http\Controllers\Api\BarangController@show');
Route::post('barang', 'App\Http\Controllers\Api\BarangController@store');
Route::put('barang/{id}', 'App\Http\Controllers\Api\BarangController@update');
Route::delete('barang/{id}', 'App\Http\Controllers\Api\BarangController@destroy');

//CRUD STOK
Route::get('stok', 'App\Http\Controllers\Api\StokController@getAll');
Route::get('stok/{id}', 'App\Http\Controllers\Api\StokController@show');
Route::post('stok', 'App\Http\Controllers\Api\StokController@store');
Route::put('stok/{id}', 'App\Http\Controllers\Api\StokController@update');
Route::delete('stok/{id}', 'App\Http\Controllers\Api\StokControllerController@destroy');

//CRUD HPP  
Route::get('hpp', 'App\Http\Controllers\Api\HPPController@getAll');
Route::get('hpp/{id}', 'App\Http\Controllers\Api\HPPController@show');
Route::post('hpp', 'App\Http\Controllers\Api\HPPController@store');
Route::put('hpp/{id}', 'App\Http\Controllers\Api\HPPController@update');
Route::delete('hpp/{id}', 'App\Http\Controllers\Api\HPPControllerController@destroy');

//CRUD PO BUYER
Route::get('po', 'App\Http\Controllers\Api\POController@getAll');
Route::get('po/{id}', 'App\Http\Controllers\Api\POController@show');
Route::post('po', 'App\Http\Controllers\Api\POController@store');
Route::put('po/{id}', 'App\Http\Controllers\Api\POController@update');
Route::delete('po/{id}', 'App\Http\Controllers\Api\POController@destroy');
Route::post('po/postBySearchData', 'App\Http\Controllers\Api\POController@postBySearchData');

//CRUD DETAIL PO
Route::get('detailpo', 'App\Http\Controllers\Api\DetailPOController@getAll');
Route::get('detailpo/{id}', 'App\Http\Controllers\Api\DetailPOController@show');
Route::post('detailpo', 'App\Http\Controllers\Api\DetailPOController@store');
Route::put('detailpo/{id}', 'App\Http\Controllers\Api\DetailPOController@update');
Route::delete('detailpo/{id}', 'App\Http\Controllers\Api\DetailPOControllerController@destroy');
Route::get('detailpo/getByPO/{id}', 'App\Http\Controllers\Api\DetailPOController@showbyPO');


//CRUD PO SUPPLIER
Route::get('posupplier', 'App\Http\Controllers\Api\POSupplierController@getAll');
Route::get('posupplier/{id}', 'App\Http\Controllers\Api\POSupplierController@show');
Route::post('posupplier', 'App\Http\Controllers\Api\POSupplierController@store');
Route::put('posupplier/{id}', 'App\Http\Controllers\Api\POSupplierController@update');
Route::delete('posupplier/{id}', 'App\Http\Controllers\Api\POSupplierController@destroy');

//Master Bulan
Route::get('bulan/getAll', 'App\Http\Controllers\Api\BulanController@getAll');
Route::get('bulan/{id}', 'App\Http\Controllers\Api\BulanController@show');

//Master Tahun
Route::get('tahun/getAll', 'App\Http\Controllers\Api\TahunController@getAll');