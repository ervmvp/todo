<x-layout>
    <x-slot:title>Rediģēt ierakstu</x-slot:title>
    <h1>Rediģēt ierakstu</h1>
    <form method="POST" action="/todos/{{ $todo->id }}">
        @csrf
        @method('PUT') 
        <label>
            Saturs:
            <input type="text" name="content" value="{{ $todo->content }}">
        </label>
        <button type="submit">Saglabāt</button>
    </form>
</x-layout>