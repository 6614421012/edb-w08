@extends('../layouts.app')


@section('title','ebd-w0-Insert Community')


@section('header')
    <h1 class="text-center text-6xl text-red-600">Insert Communities</h1>
@endsection


@section('content')
<div class="min-h-fit gap-2 w-full flex flex-col prompt-regular">
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-right">
                <a class="font-bold rounded text-xs bg-green-500 hover:bg-green-500/80 text-white p-4" href="{{ route('community.index') }}"> Back</a>
            </div>
        </div>
    </div>
    @if(session('status'))
    <div class="alert alert-success mb-1 mt-1">
        {{ session('status') }}
    </div>
    @endif
    <div>
        <form action="{{ route('community.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="flex flex-row">
            <div class="basis-1/5">
                <strong>Name :</strong>
            </div>
            <div class="basis-4/5">
                <input class=" py-2 px-3 text-gray-700 bg-blue-50 border-amber-100 rounded-xs leading-tight focus:outline-none focus:shadow-outline" name="name" type="text" placeholder="Community Name">
                @error('name')
                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="flex flex-row">
            <div class="basis-1/5">
                <strong>Location :</strong>
            </div>
            <div class="basis-4/5">
                <input class=" py-2 px-3 text-gray-700 bg-blue-50 border-amber-100 rounded-xs leading-tight focus:outline-none focus:shadow-outline" name="location" type="text" placeholder="Community Location">
                @error('name')
                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="flex flex-row">
            <div class="basis-1/5">
                <strong>District :</strong>
            </div>
            <div class="basis-4/5">
                <input class=" py-2 px-3 text-gray-700 bg-blue-50 border-amber-100 rounded-xs leading-tight focus:outline-none focus:shadow-outline" name="district" type="text" placeholder="Community District">
                @error('name')
                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="flex flex-row">
            <div class="basis-1/5">
                <strong>Province :</strong>
            </div>
            <div class="basis-4/5">
                <input class=" py-2 px-3 text-gray-700 bg-blue-50 border-amber-100 rounded-xs leading-tight focus:outline-none focus:shadow-outline" name="province" type="text" placeholder="Community Province">
                @error('name')
                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="flex flex-row">
            @foreach ($tags as $item)
                <div>
                <input class=" py-2 px-3 text-gray-700 bg-blue-50 border-amber-100 rounded-xs leading-tight focus:outline-none focus:shadow-outline"
                name="tag_id[]"
                type="checkbox"
                value="{{ $item->id }}"
                >
                <label>{{ $item->tag_name }}</label>
                </div>
            @endforeach
        </div>
        <button type="submit" class="font-bold rounded text-xs bg-blue-500 hover:bg-blue-500/80 text-white p-4">Submit</button>
        </form>
    </div>
</div>
@endsection
