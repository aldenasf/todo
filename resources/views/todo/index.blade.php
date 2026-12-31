<x-layouts.mainLayout>
    <div class="flex justify-center">
        <table class="">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($todos as $todo)
                    <tr>
                        <td>{{ $todo->title }}</td>
                        <td>{{ $todo->description }}</td>
                        <td>{{ $todo->status }}</td>
                        <td class="flex flex-row gap-2">
                            {{-- <form action="/todo/edit" method="post">
                                <button type="submit" class="p-2 rounded-lg bg-amber-400"></button>
                            </form> --}}
                            <form action="{{  URL('/todo/delete', $todo->id)  }}" method="post">
                                @method('DELETE')
                                @csrf
                                <button
                                onclick="return confirm(`Delete {{ $todo->title }}?`)"
                                type="submit" class="p-2 rounded-lg bg-red-400">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.mainLayout>
