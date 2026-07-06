<?php

use App\Http\Controllers\Pengguna\DashboardContoller;
use App\Http\Controllers\Pengguna\EventContoller;
use App\Http\Controllers\Pengguna\FasilitasContoller;
use App\Http\Controllers\Pengguna\KontakContoller;
use App\Http\Controllers\Pengguna\TentangKamiContoller;
use App\Http\Controllers\Pengguna\UlasanContoller;
use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth:pengguna'], function () {

Route::get('/',[DashboardContoller::class, 'index' ]);
Route::get('/tentang-kami',[TentangKamiContoller::class, 'index' ]);
Route::get('/event',[EventContoller::class, 'index' ]);
Route::get('/kontak',[KontakContoller::class, 'index' ]);
Route::get('/ulasan',[UlasanContoller::class, 'index' ]);
Route::post('/ulasan',[UlasanContoller::class, 'store' ]);

Route::get('/fasilitas',[FasilitasContoller::class, 'index' ]);
Route::post('/fasilitas',[FasilitasContoller::class, 'store' ]);
Route::get('/fasilitas/batal/{id}',[FasilitasContoller::class, 'destroy' ]);

});


