<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// 1. นำเข้า Model Tag
use App\Models\Tag;

// 2. ระบุชื่อคลาส TagController ให้ถูกต้อง
class TagController extends Controller
{
    public function index()
    {
        // ดึงข้อมูลทั้งหมดจากตาราง tags
        $tag = Tag::all();
        
        // ส่งข้อมูลไปยัง View
        return view('tag.index', compact('tag'));
    }
}