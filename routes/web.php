<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserController;


Route::get('login',[AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('login');
});

Route::get ('/admin/home', function() {
    return view('admin.home');
});


Route::get('/admin/user/admin/index', [UserController::class, 'index'])->name('admin.user.admin.index');
Route::get('/admin/user/siswa/index', [SiswaController::class, 'index'])->name('admin.user.siswa.index');


Route::get ('/siswa/home', function() {
    return view('siswa.home');
});


