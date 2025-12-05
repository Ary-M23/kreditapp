<?php

use App\Http\Controllers\KreditController;

Route::get('/simulasi', [KreditController::class, 'simulasi']);
Route::get('/jadwal/{kontrak_no}', [KreditController::class, 'jadwalAngsuran']); 
Route::get('/angsuran/{tanggal}', [KreditController::class, 'totalAngsuranJatuhTempo']); 
Route::get('/denda/{tanggal}', [KreditController::class, 'hitungDenda']);



// use Illuminate\Support\Facades\Route;

// /*
// |--------------------------------------------------------------------------
// | Web Routes
// |--------------------------------------------------------------------------
// |
// | Here is where you can register web routes for your application. These
// | routes are loaded by the RouteServiceProvider and all of them will
// | be assigned to the "web" middleware group. Make something great!
// |
// */

// Route::get('/', function () {
//     return view('welcome');
// });
