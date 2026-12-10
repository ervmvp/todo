<x-layout>
    <x-slot:title>Pieteikties</x-slot:title>
    <h1>Pieteikties</h1>

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <label for="email">E-pasts</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
        @error('email')
            <p>{{ $message }}</p>
        @enderror

        <label for="password">Parole</label>
        <input id="password" name="password" type="password" required>
        @error('password')
            <p>{{ $message }}</p>
        @enderror

        <label>
            <input name="remember" type="checkbox" value="1">
            Atcerēties mani
        </label>

        <button type="submit">Pieteikties</button>
    </form>

    <p>Nav konta? <a href="{{ route('register') }}">Reģistrēties</a></p>
</x-layout>
