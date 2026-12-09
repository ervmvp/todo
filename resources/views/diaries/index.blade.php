<x-layout>
    <h1>Visi diary entries</h1>
    <ul>
        @foreach ($diaries as $diary)
            <li>{{ $diary->content }}</li>
        @endforeach
    </ul>
</x-layout>