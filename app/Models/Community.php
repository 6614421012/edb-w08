<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Community extends Model
{
    // เปลี่ยนจาก 'community' เป็น 'communities' ตามรูปฐานข้อมูลของคุณครับ
    protected $table = 'communities'; 

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'communities_tag', 'community_id', 'tag_id');
    }
}