@props([
    "status"
])

<?php
$title = "";

if ($status === 'todo') {
    $title = "Todo";
} else if ($status === 'in_progress') {
    $title = "In progress";
} else if ($status === 'done') {
    $title = "Done";
}
?>

<div class="flex flex-col rounded-lg w-96 p-4 bg-gray-900 group">
    <div class="flex flex-col mb-2">
        <p class="text-xl font-bold">{{ $title }}</p>
        <p class="text-sm text-gray-400">asdasdadas</p>
    </div>
    <div class="flex flex-col w-full gap-2">
        {{ $slot }}
        <a href="{{ URL('/create?status=' . $status) }}" class="flex flex-col rounded-lg opacity-0 group-hover:opacity-100 bg-gray-900 border border-gray-800 text-gray-500 hover:bg-gray-800 cursor-pointer border-dashed px-4 py-2 text-center font-bold">
            <div class="flex flex-col">
                <p>Add item</p>
            </div>
        </a>
    </div>
</div>
