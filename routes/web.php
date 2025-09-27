<?php

use Illuminate\Support\Facades\Route;
use App\Models\DataModel;
use App\Http\Controllers\DataControl;

use App\Http\Controllers\MessageController;

Route::get('/chat', [MessageController::class, 'index'])->name('chat.index');
Route::post('/chat', [MessageController::class, 'store'])->name('chat.store');

Route::get('/', [DataControl::class, 'index'])->name('home');
Route::get('/barang', [DataControl::class, 'showBarang'])->name('barang');
Route::get('/user', [DataControl::class,'showuser'])->name('user');
Route::get('/log', [DataControl::class,'showLog'])->name('log');

Route::get('/login', [DataControl::class, 'showLogin'])->name('login');
Route::post('/login', [DataControl::class, 'login'])->name('login.post');
Route::get('/logout', [DataControl::class, 'logout'])->name('logout');

Route::get('/delete/{id}/{table}',[DataControl::class,'hapus']);

Route::get('/edit/{id}',[DataControl::class,'showedit']);
Route::get('/tambah',[DataControl::class,'showtambah']);
Route::post('/tambah',[DataControl::class,'tambah'])->name('tambah');
Route::post('/edit',[DataControl::class,'edit']);

Route::get('/tambahuser',[DataControl::class,'showtambahuser']);
Route::post('/tambahuser',[DataControl::class,'tambahuser'])->name('tambahuser');
Route::get('/edituser/{id}',[DataControl::class,'showedituser']);
Route::post('/edituser',[DataControl::class,'edituser']);

Route::get('/tambahlog',[DataControl::class,'showTambahLog']);
Route::post('/tambahlog',[DataControl::class,'tambahlog'])->name('tambahlog');
Route::get('/editlog/{id}',[DataControl::class,'showeditlog']);
Route::post('/editlog',[DataControl::class,'editlog']);
