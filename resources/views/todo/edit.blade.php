<x-layouts.mainLayout>
    <div class="flex flex-col items-center">
        <p>Editing #{{ $todo->id }}</p>
        <p>{{ $todo->title }}</p>
        <form method="POST" action="{{ URL('/edit', $todo->id) }}" enctype="multipart/form-data" class="flex flex-col w-96">
            @csrf
            @method('PUT')
            <label for="title" class="mt-4">Title</label>
            <input type="text" name="title" id="title" class="bg-gray-900" value="{{ $todo->title }}">
            <label for="description" class="mt-4">Description</label>
            <textarea name="description" id="description" rows="5" class="bg-gray-900">{{ $todo->description }}</textarea>
            <label for="status" class="mt-4">Status</label>
            <select name="status" id="status" class="bg-gray-900">
                <option {{ $todo->status === "todo" ? 'selected' : '' }} value="todo">Todo</option>
                <option {{ $todo->status === "in_progress" ? 'selected' : '' }} value="in_progress">In progress</option>
                <option {{ $todo->status === "done" ? 'selected' : '' }} value="done">Done</option>
            </select>
            <button type="submit" class="mt-4 bg-green-400 p-2">Save</button>
        </form>
    </div>
</x-layouts.mainLayout>
