   <table class="table-auto table-zebra w-8/12 ">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>คำอธิบาย</th>
                    <th>-</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tags as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->tag_name }}</td>
                    <td>
                        <form action="{{ route('tag.destroy',$item->id) }}" method="Post">
                            <a class="btn btn-primary" href="{{ route('tag.edit',$item->id) }}">Edit</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
