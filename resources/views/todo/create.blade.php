@props([
    "status" => "todo"
])

<x-layouts.mainLayout>
    <div class="flex justify-center">
        <form method="POST" action="{{ URL('/add') }}" enctype="multipart/form-data" class="flex flex-col">
            @csrf
            <label for="title" class="mt-4">Title</label>
            <input type="text" name="title" id="title" class="bg-gray-900">
            <label for="description" class="mt-4">Description</label>
            <textarea name="description" id="description" rows="5" class="bg-gray-900"></textarea>
            <label for="status" class="mt-4">Status</label>
            <select name="status" id="status" class="bg-gray-900">
                <option {{ $status === "todo" ? 'selected' : '' }} value="todo">Todo</option>
                <option {{ $status === "in_progress" ? 'selected' : '' }} value="in_progress">In progress</option>
                <option {{ $status === "done" ? 'selected' : '' }} value="done">Done</option>
            </select>
            <button type="submit" class="mt-4 bg-green-400 p-2">Create</button>
        </form>
    </div>
</x-layouts.mainLayout>
