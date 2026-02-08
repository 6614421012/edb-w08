@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <div class="w-8/12 mx-auto">
        
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-700">Edit Tag</h2>
            <a class="btn btn-success btn-sm text-white" href="{{ route('tag.index') }}">
                Back
            </a>
        </div>

        @if ($message = Session::get('success'))
        <div class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md mb-6" role="alert">
            <div class="flex">
                <div class="py-1">
                    <svg class="fill-current h-6 w-6 text-teal-500 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold">{{ $message }}</p>
                </div>
            </div>
        </div>
        @endif

        <div class="shadow-2xl rounded-lg overflow-hidden border bg-white">
            <form action="{{ route('tag.update', $tag->id) }}" method="POST">
                @csrf 
                @method('PUT')
                
                <table class="table w-full border-collapse">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th colspan="2" class="py-4 px-6 text-lg text-left">รายละเอียดการแก้ไข</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="w-1/3 bg-gray-50 font-bold px-6 border-r text-gray-700">
                                Title Description <span class="text-red-500">*</span>
                            </td>
                            <td class="px-6 py-8">
                                <input type="text" 
                                       name="tag_name" 
                                       value="{{ old('tag_name', $tag->tag_name) }}" 
                                       placeholder="Tag Name"
                                       class="input input-bordered w-full focus:outline-blue-500 @error('tag_name') border-red-500 @enderror">
                                
                                @error('tag_name')
                                    <div class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</div>
                                @enderror
                            </td>
                        </tr>

                        <tr class="border-t">
                            <td class="bg-gray-50 border-r"></td>
                            <td class="px-6 py-4 flex gap-2">
                                <button type="submit" class="btn btn-warning px-8 shadow-md font-bold">
                                    Update Tag
                                </button>
                                <a href="{{ route('tag.index') }}" class="btn btn-ghost border-gray-300">
                                    Cancel
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </form>
        </div>
    </div>
</div>
@endsection