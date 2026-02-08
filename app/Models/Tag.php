<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
// เรียกใช้ Model Community เพื่อให้ระบบรู้จัก Class นี้อย่างแน่นอน
use App\Models\Community; 

class Tag extends Model
{
    // กำหนดชื่อตารางในฐานข้อมูล
    protected $table = 'tag'; 

    // กำหนดฟิลด์ที่อนุญาตให้บันทึกข้อมูลได้ (Mass Assignment)
    protected $fillable = ['tag_name'];

    /**
     * ความสัมพันธ์แบบ Many-to-Many กับตาราง Community
     * เชื่อมโยงผ่านตารางกลาง 'communities_tag'
     */
    public function communities(): BelongsToMany
    {
        return $this->belongsToMany(
            Community::class,      // Model ปลายทาง
            'communities_tag',    // ชื่อตารางกลาง (Pivot Table)
            'tag_id',             // Foreign Key ของตาราง Tag ในตารางกลาง
            'communities_id'        // Foreign Key ของตาราง Community ในตารางกลาง
        );
    }
}