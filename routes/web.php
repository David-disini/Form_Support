<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'prosesLogin']);
Route::post('logout', [AuthController::class, 'logout']);

Route::get('/laporan', [LaporanController::class, 'indexUser'])->name('laporan.user');
Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');

Route::get('/admin/laporan', [LaporanController::class, 'indexAdmin'])->name('laporan.admin');
Route::patch('/admin/laporan/{laporan}', [LaporanController::class, 'updateStatus'])->name('laporan.update');

Route::post('/notifikasi/{id}/baca', [LaporanController::class, 'readNotification'])->name('notif.read');
Route::post('/notifikasi/baca-semua', [LaporanController::class, 'readAllNotifications'])->name('notif.readAll');
