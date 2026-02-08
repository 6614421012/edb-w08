@extends('../layouts.app')




@section('title','ebd-w0')




@section('header')
    <h1 class="text-center text-6xl text-red-600 prompt-bold">Community</h1>
@endsection
   
@section('content')
    <div class="min-h-fit gap-2 w-full flex flex-col prompt-regular">
        <div>
            <a class="bg-green-500 hover:bg-green-700 text-white py-2 px-4 rounded" href="{{ route('community.create') }}">Create</a>
        </div>
        <div>
            <table class="table-auto border-collapse border border-amber-950 w-10/12 mx-auto">
                <thead>
                    <tr>
                        <th class="border border-amber-950">ID</th>
                        <th class="border border-amber-950">ชื่อชุมชน</th>
                        <th class="border border-amber-950">Location</th>
                        <th class="border border-amber-950">District</th>
                        <th class="border border-amber-950">Province</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($communities as $item)
                    <tr>
                        <td class="border border-amber-950">{{ $item->id }}</td>
                        <td class="border border-amber-950">{{ $item->name }}</td>
                        <td class="border border-amber-950">{{ $item->location }}</td>
                        <td class="border border-amber-950">{{ $item->district }}</td>
                        <td class="border border-amber-950">{{ $item->province }}</td>
                        <td>
                        <form action="{{ route('community.destroy',$item->id) }}" method="Post">
                            <a class="bg-amber-500 hover:bg-amber-700 text-white py-2 px-4 rounded" href="{{ route('community.edit',$item->id) }}">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white py-2 px-4 rounded">
                                <span class="material-symbols-outlined">delete</span>
                            </button>
                        </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
