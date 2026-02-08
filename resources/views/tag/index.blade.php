@extends('layouts.app')

@section('title', 'Tag Management')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800 flex items-center gap-3">
                <span class="material-symbols-outlined text-4xl text-blue-600">sell</span>
                จัดการข้อมูลแท็ก (Tag Management)
            </h1>
        </div>
        <a href="{{ route('tag.create') }}" class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-lg transition-all transform hover:-translate-y-1">
            <span class="material-symbols-outlined">add_circle</span>
            เพิ่มแท็กใหม่
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
        <table class="w-full text-left">
            <thead class="bg-gray-800 text-white text-sm uppercase">
                <tr>
                    <th class="px-6 py-4 border-b border-gray-700">ลำดับ (ID)</th>
                    <th class="px-6 py-4 border-b border-gray-700">ชื่อแท็ก</th>
                    <th class="px-6 py-4 border-b border-gray-700 text-center">จำนวนชุมชน</th>
                    <th class="px-6 py-4 border-b border-gray-700 text-center">เครื่องมือ</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($tags as $item)
                <tr class="hover:bg-blue-50/50 transition duration-150">
                    <td class="px-6 py-4 font-mono text-gray-400">#{{ $item->id }}</td>
                    <td class="px-6 py-4">
                        <span class="font-bold text-gray-800 text-lg">{{ $item->tag_name }}</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="inline-flex items-center px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                            {{ $item->communities->count() }} ชุมชน
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('tag.show', $item->id) }}" class="flex items-center gap-1 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white px-3 py-1.5 rounded-lg border border-emerald-200 transition font-medium text-sm">
                                <span class="material-symbols-outlined text-sm">visibility</span> ดูรายละเอียด
                            </a>
                            <a href="{{ route('tag.edit', $item->id) }}" class="flex items-center gap-1 bg-amber-50 text-amber-600 hover:bg-amber-600 hover:text-white px-3 py-1.5 rounded-lg border border-amber-200 transition font-medium text-sm">
                                <span class="material-symbols-outlined text-sm">edit</span> แก้ไข
                            </a>
                            <form action="{{ route('tag.destroy', $item->id) }}" method="POST" onsubmit="return confirm('คุณแน่ใจหรือไม่ที่จะลบแท็กนี้?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="flex items-center gap-1 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white px-3 py-1.5 rounded-lg border border-red-200 transition font-medium text-sm">
                                    <span class="material-symbols-outlined text-sm">delete</span> ลบ
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if($tags->isEmpty())
        <div class="py-20 text-center text-gray-400">
            <span class="material-symbols-outlined text-6xl block mb-2">inventory_2</span>
            <p>ยังไม่มีข้อมูลแท็กในระบบ</p>
        </div>
        @endif
    </div>

    <div class="mt-6">
        {{ $tags->links() }}
    </div>
</div>
@endsection