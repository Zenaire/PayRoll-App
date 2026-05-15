<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/action/login', [AuthController::class, 'actionLogin'])->name('action.login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware(['auth'])->group(function () {

    Route::post('/profile/upload', [ProfileController::class, 'upload'])
        ->name('profile.upload');

});


Route::middleware(['role:admin'])->group(function () {

    Route::get('/admin', function () {
        return view('admin.index');
    });

    Route::get('/position', function () {
        return view('admin.position');
    });

    Route::get('/employee', function () {
        return view('admin.pegawai');
    });

    Route::get('/user', function () {
        return view('admin.pengguna');
    });

    Route::get('/payroll', function () {
        return view('admin.payroll');
    });

    Route::get('/admin.attendance', function () {
        return view('admin.attendance');
    });

});


Route::middleware(['role:user'])->group(function () {

    Route::get('/attendance', function () {
        return view('user.kehadiran');
    });

});