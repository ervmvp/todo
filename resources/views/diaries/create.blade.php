<x-layout> 
    <x-slot:title>Izveidot uzdevumu</x-slot:title>
    <h1>Izveidot uzdevumu</h1>
    <form action="/diaries" method="POST">
        @csrf
        <input name="title" />
        @error("title")
            <p>{{ $message }}</p>
        @enderror
        <textarea name="content"></textarea>
        @error("content")
            <p>{{ $message }}</p>
        @enderror
        <input name="date" />
        @error("date")
            <p>{{ $message }}</p>
        @enderror
        <button>Saglabāt</button>
    </form>
</x-layout>