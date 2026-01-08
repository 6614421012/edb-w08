<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    /**
     * Display a listing of the tags.
     */
    public function index()
    {
        // ใช้ paginate แทน all() เพื่อรองรับกรณีข้อมูลมีจำนวนมาก
        $tags = Tag::orderBy('id', 'desc')->paginate(10);
        return view('tag.index', compact('tags'));
    }

    /**
     * Show the form for creating a new tag.
     */
    public function create()
    {
        return view('tag.create');
    }

    /**
     * Store a newly created tag in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tag_name' => 'required|string|max:255|unique:tags,tag_name',
        ]);

        Tag::create($validated);

        return redirect()->route('tag.index')
            ->with('success', 'สร้าง Tag ใหม่เรียบร้อยแล้ว');
    }

    /**
     * Display the specified tag.
     */
    public function show(Tag $tag)
    {
        // Laravel จะหาข้อมูลจาก ID ให้โดยอัตโนมัติผ่าน Route Model Binding
        return view('tag.show', compact('tag'));
    }

    /**
     * Show the form for editing the specified tag.
     */
    public function edit(Tag $tag)
    {
        return view('tag.edit', compact('tag'));
    }

    /**
     * Update the specified tag in storage.
     */
    public function update(Request $request, Tag $tag)
    {
        $validated = $request->validate([
            'tag_name' => 'required|string|max:255|unique:tags,tag_name,' . $tag->id,
        ]);

        $tag->update($validated);

        return redirect()->route('tag.index')
            ->with('success', 'แก้ไขข้อมูล Tag เรียบร้อยแล้ว');
    }

    /**
     * Remove the specified tag from storage.
     */
    public function destroy(Tag $tag)
    {
        $tag->delete();

        return redirect()->route('tag.index')
            ->with('success', 'ลบ Tag เรียบร้อยแล้ว');
    }
}