<x-layout>
    <x-slot:title>Vadības panelis</x-slot:title>
    <h1>Sveiks, {{ auth()->user()->name }}!</h1>

    <p><a href="{{ url('/todos') }}">Mani uzdevumi</a></p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Izrakstīties</button>
    </form>
</x-layout>
