<x-layouts.mainLayout>
    {{-- this is a comment --}}
    {{--
        it is also
        a multi line
        comment
    --}}
    <!-- this is also a comment -->
    <!--
        this is also a comment
    -->

    <p>Hello from view!</p>

    <p>{{ $test }}</p>

    @php
        echo "Hello from @php";
    @endphp

    @for ($i=0; $i<10; $i++)
        @if ($i % 2 === 0 )
            <p class="text-red-500">{{ $i }}</p>
        @else
            <p>{{ $i }}</p>
        @endif
    @endfor
</x-layouts.main-layout>
