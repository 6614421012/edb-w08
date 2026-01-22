<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
use App\Http\Controllers\GalleryImageController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ExpertPersonController; // เพิ่ม Controller สำหรับผู้เชี่ยวชาญ

// เปลี่ยนหน้าแรกให้ Redirect ไปที่หน้ารายชื่อพนักงาน
Route::get('/', function () {
    return redirect('/staff'); 
});

// Route สำหรับระบบเดิม
Route::get('/gallery_image', [GalleryImageController::class, 'index']);
Route::resource('/tag', TagController::class);
Route::resource('/staff', StaffController::class);

// --- โจทย์ข้อ 1: เพิ่ม Route สำหรับผู้เชี่ยวชาญ ---
Route::resource('/expert', ExpertPersonController::class);