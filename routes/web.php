<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\XacThucController;

Route::get('/dang-ky', [XacThucController::class, 'hienThiDangKy'])->name('dangky');
Route::post('/dang-ky', [XacThucController::class, 'xuLyDangKy'])->name('dangky.xuly');


Route::get('/', function () {
    return view('welcome');
});
