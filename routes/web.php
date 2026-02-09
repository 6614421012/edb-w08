<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
use App\Http\Controllers\GalleryImageController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ExpertPersonController; // เพิ่ม Controller สำหรับผู้เชี่ยวชาญ
use App\Http\Controllers\StudentProgramChartController;
use App\Http\Controllers\CommunityController;

// เปลี่ยนหน้าแรกให้ Redirect ไปที่หน้ารายชื่อพนักงาน
Route::get('/', function () {
    return redirect('/staff'); 
});

// Route สำหรับระบบเดิม
Route::get('/gallery_image', [GalleryImageController::class, 'index']);
Route::resource('/tag', TagController::class);
Route::resource('/staff', StaffController::class);
Route::get('student-program-chart',[StudentProgramChartController::class,'index']);
Route::resource('/community', CommunityController::class);
Route::get('/spotify-chart', [App\Http\Controllers\SpotifyChartController::class, 'index']);

// --- โจทย์ข้อ 1: เพิ่ม Route สำหรับผู้เชี่ยวชาญ ---
Route::resource('/expert', ExpertPersonController::class);