<?php

use App\Http\Controllers\DeviceLogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\LogViewController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IlacController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/',[HomeController::class,'index'])->name('home');

// İlaç rotaları
Route::get('/ilaclar', [IlacController::class, 'index'])->name('ilaclar.index');
Route::get('/ilaclar/create', [IlacController::class, 'create'])->name('ilaclar.create');
Route::post('/ilaclar', [IlacController::class, 'store'])->name('ilaclar.store');
Route::patch('/ilaclar/{id}/alindi', [IlacController::class, 'alindiOlarakIsaretle'])->name('ilaclar.alindi');
Route::post('/ilaclar/sifirla', [IlacController::class, 'tumIlaclariSifirla'])->name('ilaclar.sifirla');
Route::delete('/ilaclar/{ilac}', [IlacController::class, 'destroy'])->name('ilaclar.destroy');
Route::delete('/ilaclar/kutu/{kutu}', [IlacController::class, 'kutuTemizle'])->name('ilaclar.kutu.temizle');
Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
// API rotaları
Route::get('/api/ilaclar', [IlacController::class, 'api']);
Route::get('/api/dolu-kutular', [IlacController::class, 'doluKutulariGetirAPI']);
Route::get('/api/gunler', [IlacController::class, 'gunleriGetirAPI']);
