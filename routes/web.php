<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;

Route::get('/', function () {
    return view('welcome');
});

// กำหนดเส้นทางสำหรับหน้าแสดงรายการ Tag
Route::get('/tag', [TagController::class, 'index']);

Route::get('/gallery_image', [GalleryIamgeController::class,'index']);