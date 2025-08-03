<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthController;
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

Route::get('/', function () {
    return view('welcome');
});

Route::get('anggotas',[AnggotaController::class,'index'])->name('anggotas.index');
Route::get('anggotas/create',[AnggotaController::class,'create'])->name('anggotas.create');
Route::post('anggotas',[AnggotaController::class,'store'])->name('anggotas.store');
Route::get('anggotas/{id}/edit',[AnggotaController::class,'edit'])->name('anggotas.edit');
Route::put('anggotas/{id}',[AnggotaController::class,'update'])->name('anggotas.update');
Route::delete('anggotas/{id}',[AnggotaController::class,'destroy'])->name('anggotas.destroy');

Route::get('login',[AuthController::class,'index'])->name('auth.login');
Route::get('login/action',[AuthController::class,'loginAction'])->name('auth.action');