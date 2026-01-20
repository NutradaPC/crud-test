<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckAuth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController; // 1. อย่าลืมเรียกใช้ UserController

Route::middleware([CheckAuth::class])->group(function () {
    // 2. เปลี่ยน Route '/' ให้เรียกไปที่ UserController เมธอด index
    Route::get('/', [UserController::class, 'index'])->name('users.index');
    
    // 3. เพิ่ม Route สำหรับการบันทึกข้อมูล (Create)
    Route::post('/users', [UserController::class, 'store'])->name('users.store');

    // 4. เพิ่ม Route สำหรับ Update และ Delete เพื่อให้ครอบคลุม
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});

// ... ส่วน Login/Register ของเดิม ...
Route::get('/login', function () { return view('login'); });
Route::post('/login',[AuthController::class,'login']);
Route::get('/logout',[AuthController::class,'logout']);
Route::get('/register', function () { return view('register'); });
Route::post('/register',[AuthController::class,'register']);