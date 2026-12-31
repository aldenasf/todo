<x-layouts.mainLayout>
    <div class="flex justify-center gap-2">
        <x-todo.section status="todo">
        @foreach ($todos as $todo)
                @if ($todo->status == "todo")
                    <x-todo.card todoId="{{ $todo->id }}" todoTitle="{{ $todo->title }}" />
                @endif
        @endforeach
        </x-todo.section>
        <x-todo.section status="in_progress">
        @foreach ($todos as $todo)
                @if ($todo->status == "in_progress")
                    <x-todo.card todoId="{{ $todo->id }}" todoTitle="{{ $todo->title }}" />
                @endif
        @endforeach
        </x-todo.section>
        <x-todo.section status="done">
        @foreach ($todos as $todo)
                @if ($todo->status == "done")
                    <x-todo.card todoId="{{ $todo->id }}" todoTitle="{{ $todo->title }}" />
                @endif
        @endforeach
        </x-todo.section>
    </div>
</x-layouts.mainLayout>
