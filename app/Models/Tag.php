<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    // ระบุชื่อตารางให้ตรงกับฐานข้อมูล
    protected $table = "tag"; 
    
    protected $fillable = ['tag_name'];
}