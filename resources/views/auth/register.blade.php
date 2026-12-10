<x-layout>
    <x-slot:title>Reģistrēties</x-slot:title>
    <h1>Reģistrēties</h1>

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <label for="name">Vārds</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus>
        @error('name')
            <p>{{ $message }}</p>
        @enderror

        <label for="email">E-pasts</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required>
        @error('email')
            <p>{{ $message }}</p>
        @enderror

        <label for="password">Parole</label>
        <input id="password" name="password" type="password" required>

        <label for="password_confirmation">Atkārtot paroli</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required>
        @error('password')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Izveidot kontu</button>
    </form>

    <p>Jau ir konts? <a href="{{ route('login') }}">Pieteikties</a></p>
</x-layout>
