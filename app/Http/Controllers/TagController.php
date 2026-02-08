<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    /**
     * แสดงรายการ Tag ทั้งหมดพร้อมระบบแบ่งหน้า
     */
    public function index() {
    // แก้จาก 'Communities' เป็น 'communities'
    $tags = Tag::with('communities')->orderBy('id', 'desc')->paginate(10);
    return view('tag.index', compact('tags'));
}

    /**
     * แสดงฟอร์มสร้าง Tag
     */
    public function create() {
        return view('tag.create');
    }

    /**
     * บันทึกข้อมูล Tag ใหม่ พร้อมข้อความแจ้งเตือนภาษาไทย
     */
    public function store(Request $request) 
    {
        // 1. ตรวจสอบข้อมูล (Validation) พร้อมข้อความแจ้งเตือนภาษาไทย
        $request->validate([
            'tag_name' => 'required|string|max:255|unique:tag,tag_name',
        ], [
            'tag_name.required' => 'กรุณากรอกชื่อแท็กด้วยครับ',
            'tag_name.unique' => 'ชื่อแท็กนี้มีอยู่ในระบบแล้วครับ',
            'tag_name.max' => 'ชื่อแท็กต้องมีความยาวไม่เกิน 255 ตัวอักษร',
        ]);

        // 2. บันทึกข้อมูล
        Tag::create($request->all());

        // 3. กลับไปยังหน้า index พร้อมข้อความแจ้งเตือน
        return redirect()->route('tag.index')->with('success', 'บันทึกข้อมูลแท็กเรียบร้อยแล้ว');
    }

    /**
     * แสดงรายละเอียด Tag และชุมชนที่เกี่ยวข้อง
     */
    public function show(Tag $tag) {
        $tag->load('communities'); 
        return view('tag.show', compact('tag'));
    }

    /**
     * แสดงฟอร์มแก้ไข Tag
     */
    public function edit(Tag $tag) {
        return view('tag.edit', compact('tag'));
    }

    /**
     * อัปเดตข้อมูล Tag พร้อมตรวจสอบความซ้ำยกเว้น ID ปัจจุบัน
     */
    public function update(Request $request, Tag $tag) 
    {
        $request->validate([
            'tag_name' => 'required|string|max:255|unique:tag,tag_name,' . $tag->id,
        ], [
            'tag_name.required' => 'กรุณากรอกชื่อแท็กด้วยครับ',
            'tag_name.unique' => 'ชื่อแท็กนี้มีอยู่ในระบบแล้วครับ',
        ]);

        $tag->update($request->all());

        return redirect()->route('tag.index')->with('success', 'อัปเดตข้อมูลแท็กเรียบร้อยแล้ว');
    }

    /**
     * ลบ Tag และตัดความสัมพันธ์ในตารางกลาง
     */
    public function destroy(Tag $tag) {
        // ลบความสัมพันธ์ในตาราง communities_tag ก่อนเพื่อป้องกันข้อมูลขยะ
        $tag->communities()->detach(); 
        $tag->delete();

        return redirect()->route('tag.index')->with('success', 'ลบ Tag เรียบร้อยแล้ว');
    }
}