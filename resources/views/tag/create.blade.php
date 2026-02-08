@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto my-10 px-4">
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
        <div class="bg-blue-600 p-4 text-white font-bold text-lg flex items-center gap-2">
            <span class="material-symbols-outlined">add_box</span>
            เพิ่มข้อมูลแท็กใหม่ (Create Tag)
        </div>
        
        <form action="{{ route('tag.store') }}" method="POST" class="p-0">
            @csrf
            <table class="w-full text-left border-collapse">
                <tbody>
                    <tr class="border-b border-gray-100">
                        <td class="w-1/3 bg-gray-50 p-6 font-bold text-gray-700 border-r text-right">
                            ชื่อแท็ก (Tag Name) <span class="text-red-500">*</span> :
                        </td>
                        <td class="p-6">
                            <input type="text" name="tag_name" 
                                   class="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition"
                                   placeholder="เช่น แหล่งท่องเที่ยว, อาหารพื้นเมือง"
                                   value="{{ old('tag_name') }}" required>
                            @error('tag_name')
                                <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>
                            @enderror
                        </td>
                    </tr>

                    <tr class="bg-gray-50">
                        <td class="p-6 border-r italic text-gray-400 text-sm text-right">ดำเนินการ :</td>
                        <td class="p-6">
                            <div class="flex gap-3">
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-8 rounded-lg shadow-md transition transform active:scale-95">
                                    บันทึกข้อมูล
                                </button>
                                <a href="{{ route('tag.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white py-2 px-8 rounded-lg transition shadow-sm text-center">
                                    ยกเลิก
                                </a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </form>
    </div>
</div>
@endsection