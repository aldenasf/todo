@props([
    "todoId",
    "todoTitle"
])

<div class="flex flex-col rounded-lg bg-gray-800 p-4">
    <div class="flex flex-col">
        <p class="text-xs text-gray-400">#{{ $todoId }}</p>
        <p>{{ $todoTitle }}</p>
    </div>
    <div class="flex flex-row gap-1 items-center mt-1">
        <a href="{{ URL("/edit", $todoId) }}" class="bg-yellow-700 text-xs py-1 px-2 rounded-lg w-fit h-fit">Edit</a>
        <form action="{{  URL("/delete", $todoId)  }}" method="post">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Delete {{ $todoTitle }}?\nThis action cannot be undone!')" type="submit" class="bg-red-700 py-1 px-2 rounded-lg text-xs cursor-pointer">Delete</button>
        </form>
    </div>
</div>
