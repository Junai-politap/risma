<?php

use App\Http\Controllers\Backend\BookingController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\FasilitasController;
use App\Http\Controllers\Backend\EventController;
use App\Http\Controllers\Backend\FasilitasPendukungController;
use App\Http\Controllers\Backend\FasilitasUtamaController;
use App\Http\Controllers\Backend\KontakController;
use App\Http\Controllers\Backend\PenggunaController;
use App\Http\Controllers\Backend\UlasanController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'auth:admin'], function () {

    Route::get('/',[DashboardController::class, 'index' ]);
    Route::resource('fasilitas', FasilitasController::class);

    Route::get('/dashboard',[DashboardController::class, 'index' ]);


    Route::get('/event',[EventController::class, 'index' ]);
    Route::get('/event/create',[EventController::class, 'create' ]);
    Route::post('/event',[EventController::class, 'store' ]);
    Route::get('/event/show/{id}',[EventController::class, 'show' ]);
    Route::get('/event/edit/{id}',[EventController::class, 'edit' ]);
    Route::put('/event/update/{id}',[EventController::class, 'update' ]);
    Route::get('/event/delete/{id}',[EventController::class, 'destroy' ]);


    Route::get('/fasilitas-utama',[FasilitasUtamaController::class, 'index' ]);
    Route::get('/fasilitas-utama/create',[FasilitasUtamaController::class, 'create' ]);
    Route::post('/fasilitas-utama',[FasilitasUtamaController::class, 'store' ]);
    Route::get('/fasilitas-utama/show/{id}',[FasilitasUtamaController::class, 'show' ]);
    Route::get('/fasilitas-utama/edit/{id}',[FasilitasUtamaController::class, 'edit' ]);
    Route::put('/fasilitas-utama/update/{id}',[FasilitasUtamaController::class, 'update' ]);
    Route::get('/fasilitas-utama/delete/{id}',[FasilitasUtamaController::class, 'destroy' ]);


    Route::get('/fasilitas-pendukung',[FasilitasPendukungController::class, 'index' ]);
    Route::get('/fasilitas-pendukung/create',[FasilitasPendukungController::class, 'create' ]);
    Route::post('/fasilitas-pendukung',[FasilitasPendukungController::class, 'store' ]);
    Route::get('/fasilitas-pendukung/show/{id}',[FasilitasPendukungController::class, 'show' ]);
    Route::get('/fasilitas-pendukung/edit/{id}',[FasilitasPendukungController::class, 'edit' ]);
    Route::put('/fasilitas-pendukung/update/{id}',[FasilitasPendukungController::class, 'update' ]);
    Route::get('/fasilitas-pendukung/delete/{id}',[FasilitasPendukungController::class, 'destroy' ]);


    Route::get('/ulasan',[UlasanController::class, 'index' ]);
    Route::get('/ulasan/show/{id}',[UlasanController::class, 'show' ]);
    Route::get('/ulasan/delete/{id}',[UlasanController::class, 'destroy' ]);
    Route::post('/ulasan/import',[UlasanController::class, 'import' ]);


    Route::get('/kontak',[KontakController::class, 'index' ]);


    Route::get('pengguna',[PenggunaController::class, 'index' ]);
    Route::post('pengguna',[PenggunaController::class, 'store' ]);
    Route::get('pengguna/show/{id}',[PenggunaController::class, 'show' ]);
    Route::get('pengguna/edit/{id}',[PenggunaController::class, 'edit' ]);
    Route::put('pengguna/update/{id}',[PenggunaController::class, 'update' ]);
    Route::get('pengguna/delete/{id}',[PenggunaController::class, 'destroy' ]);
    Route::put('pengguna/verifikasi/{pengguna}', [PenggunaController::class, 'verifikasi']);

    Route::get('booking', [BookingController::class, 'index']);
    Route::get('booking/show/{id}', [BookingController::class, 'show']);
    Route::put('booking/verifikasi/{booking}', [BookingController::class, 'verifikasi']);
    Route::put('booking/ditolak/{booking}', [BookingController::class, 'ditolak']);
    Route::put('booking/selesai/{booking}', [BookingController::class, 'selesai']);
    Route::get('booking-selesai', [BookingController::class, 'bookingSelesai']);
    Route::get('booking-ditolak', [BookingController::class, 'bookingDitolak']);
    Route::put('/booking/konfirmasi/{id}', [BookingController::class, 'konfirmasi']);

});
