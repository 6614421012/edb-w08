@extends('../layouts.app')

@section('content')
<div class="container mx-auto p-6 prompt-regular">
    <div class="w-10/12 mx-auto shadow-2xl rounded-lg overflow-hidden border border-gray-200 bg-white">
        <div class="bg-blue-600 p-4 text-white">
            <h2 class="text-xl font-bold">แก้ไขข้อมูลชุมชน (Edit Community)</h2>
        </div>

        <form action="{{ route('community.update', $community->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <table class="table w-full border-collapse">
                <tbody>
                    @php $fields = ['name' => 'ชื่อชุมชน', 'location' => 'ตำแหน่ง', 'district' => 'อำเภอ', 'province' => 'จังหวัด']; @endphp
                    
                    @foreach($fields as $field => $label)
                    <tr>
                        <td class="w-1/4 bg-gray-50 font-bold px-6 py-3 border-r border-b text-gray-700">{{ $label }}</td>
                        <td class="px-6 py-3 border-b">
                            <input type="text" name="{{ $field }}" value="{{ old($field, $community->$field) }}" 
                                   class="input input-bordered w-full input-sm">
                        </td>
                    </tr>
                    @endforeach

                    <tr>
                        <td class="bg-gray-50 font-bold px-6 py-3 border-r border-b text-gray-700 text-blue-600">
                            แท็กที่เกี่ยวข้อง
                        </td>
                        <td class="px-6 py-3 border-b">
                            <div class="grid grid-cols-3 gap-2">
                                @php $selected = $selectedTagIds ?? $community->tags->pluck('id')->toArray(); @endphp
                                @foreach ($tags as $item)
                                <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-100 p-1 rounded transition">
                                    <input type="checkbox" name="tag_id[]" value="{{ $item->id }}" 
                                           class="checkbox checkbox-primary checkbox-sm"
                                           @checked(in_array($item->id, $selected))>
                                    <span class="text-sm">{{ $item->tag_name }}</span>
                                </label>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="bg-gray-50 px-6 py-4 flex gap-2 justify-end">
                <a href="{{ route('community.index') }}" class="btn btn-ghost btn-sm">ยกเลิก</a>
                <button type="submit" class="btn btn-primary btn-sm px-6 shadow-md font-bold">
                    บันทึกการเปลี่ยนแปลง
                </button>
            </div>
        </form>
    </div>
</div>
@endsection