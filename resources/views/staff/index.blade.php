@extends('layouts.app')

@section('title','Staff List')

@section('header')
    <h1 class="text-center text-6xl text-red-600 prompt-bold">Staff List</h1>
@endsection
    
@section('content')
    <div class="container mx-auto">
        <div class="mb-4">
            <a class="font-bold rounded text-xs bg-blue-500 hover:bg-green-500/80 text-white p-4"
            href="{{ route('staff.create') }}"> Create Staff</a>
        </div>
        <div class="overflow-x-auto">
            <table class="table w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border p-2">ID</th>
                        <th class="border p-2">ชื่อ-นามสกุล</th>
                        <th class="border p-2">หน่วยงาน</th>
                        <th class="border p-2">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($staffs as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="border p-2 text-center">{{ $item->id }}</td>
                        <td class="border p-2">
                            {{ $item->title?->tit_name }} {{ $item->fname }} {{ $item->lname }}
                        </td>
                        <td class="border p-2">
                            {{ $item->organization?->org_name }}
                        </td>
                        <td class="border p-2 text-center">
                            <form action="{{ route('staff.destroy', $item->id) }}" method="POST" class="inline">
                                <a class="btn btn-primary btn-sm" href="{{ route('staff.edit', $item->id) }}">Edit</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('ยืนยันการลบ?')">Delete</button>
                                <a class="btn btn-sm btn-warning" href="{{ route('staff.show', $item->id) }}">Detail</a>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection