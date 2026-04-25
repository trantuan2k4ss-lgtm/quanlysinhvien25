<?php

use App\Http\Controllers\TrananhtuanController;
use Illuminate\Support\Facades\Route;


Route::get('/sinh-vien', [TrananhtuanController::class, 'index']);
// Nếu Tuấn muốn trang chủ tự động mở trang sinh viên
Route::get('/', function () {
    return redirect()->route('sinhvien.index');
});
