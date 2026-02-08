@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto my-10 px-6">
    <div class="flex justify-between items-center mb-8 border-b-2 border-blue-100 pb-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800">Tag: <span class="text-blue-600">#{{ $tag->tag_name }}</span></h1>
            <p class="text-gray-400 mt-1 uppercase text-xs tracking-widest">Detail & Relationship Information</p>
        </div>
        <a href="{{ route('tag.index') }}" class="btn bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg flex items-center gap-2">
            <span class="material-symbols-outlined">arrow_back</span> กลับ
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-700 flex items-center">
                <span class="material-symbols-outlined mr-2 text-blue-500">hub</span>
                รายการชุมชนที่เชื่อมโยงกับแท็กนี้
            </h2>
        </div>
        
        <table class="w-full text-left">
            <thead class="bg-blue-50 text-blue-800 uppercase text-xs font-bold">
                <tr>
                    <th class="px-6 py-4">ID ชุมชน</th>
                    <th class="px-6 py-4">ชื่อชุมชน</th>
                    <th class="px-6 py-4">อำเภอ/จังหวัด</th>
                    <th class="px-6 py-4 text-center">จัดการชุมชน</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($tag->communities as $community)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-mono text-blue-400">#{{ $community->id }}</td>
                    <td class="px-6 py-4 font-bold text-gray-800">{{ $community->name }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $community->district }}, {{ $community->province }}</td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('community.show', $community->id) }}" class="text-blue-600 hover:underline">View Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-20 text-center text-gray-400 italic bg-gray-50/50">
                        <span class="material-symbols-outlined text-5xl mb-2">error_outline</span>
                        <p>ไม่มีชุมชนใดที่ใช้แท็กนี้ในขณะนี้</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection