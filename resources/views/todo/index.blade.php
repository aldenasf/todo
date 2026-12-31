<x-layouts.mainLayout>
    <div class="flex justify-center">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($todos as $todo)
                    <tr>
                        <td>{{ $todo->title }}</td>
                        <td>{{ $todo->description }}</td>
                        <td>{{ $todo->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.mainLayout>
