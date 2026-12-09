require_once welcome.blade.php;
<x-layout>
    <x-slot:title>Rediģēt entry</x-slot:title>
    <h1>Rediģēt diary entry </h1>
    <form method="POST" action="/diary/{{ $diary->id }}">
        @csrf
        @method('PUT') 
        <label>
            Saturs:
            <input type="text" name="titles" value="{{ $todo->titles }}">
        </label>
        <button type="submit">Saglabāt</button>
    </form>
</x-layout>