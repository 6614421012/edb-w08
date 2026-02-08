@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto my-10 px-4">
    <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
        <div class="bg-slate-800 p-5 text-white font-bold text-center text-xl">
            เพิ่มข้อมูลพนักงานใหม่ (Create Staff)
        </div>

        <form action="{{ route('staff.store') }}" method="POST" class="p-0">
            @csrf
            <table class="w-full text-left border-collapse">
                <tbody>
                    <tr class="border-b border-gray-100">
                        <td class="w-1/3 bg-gray-50 p-6 font-bold text-gray-700 border-r text-right">คำนำหน้าชื่อ :</td>
                        <td class="p-6">
                            <select name="title_id" class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                                <option value="">เลือกข้อมูล...</option>
                                @foreach($titles as $title)
                                    <option value="{{ $title->id }}">{{ $title->title_name }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                    <tr class="border-b border-gray-100">
                        <td class="bg-gray-50 p-6 font-bold text-gray-700 border-r text-right">ชื่อ-นามสกุล :</td>
                        <td class="p-6">
                            <input type="text" name="name" class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500" placeholder="กรอกชื่อพนักงาน">
                        </td>
                    </tr>
                    <tr class="bg-gray-50">
                        <td class="p-6 border-r"></td>
                        <td class="p-6">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-10 rounded shadow-md transition">
                                บันทึกข้อมูล
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </form>
    </div>
</div>
@endsection