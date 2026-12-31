<x-layouts.mainLayout>
<div class="flex justify-center">
    <form method="POST" action="{{ URL('todo/add') }}" enctype="multipart/form-data" class="flex flex-col">
        @csrf
        <label for="title" class="mt-4">Title</label>
        <input type="text" name="title" id="title" class="bg-gray-200">
        <label for="description" class="mt-4">Description</label>
        <textarea name="description" id="description" rows="3"  class="bg-gray-200"></textarea>
        <label for="status" class="mt-4">Status</label>
        <select name="status" id="status"  class="bg-gray-200">
            <option value="todo">Todo</option>
            <option value="in_progress">In progress</option>
            <option value="done">Done</option>
        </select>
        <button type="submit" class="mt-4 bg-green-400 p-2">Submit</button>
    </form>
</div>
</x-layouts.mainLayout>
