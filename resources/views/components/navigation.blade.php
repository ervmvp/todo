<header class="site-header">
    <div class="site-header__inner">
        <a class="site-brand" href="/">Uzdevumi</a>

        <nav class="site-nav" aria-label="Galvenā navigācija">
            <a href="/">Sākums</a>
            <a href="/todos">Uzdevumi</a>
            <a href="/diaries">Dienasgrāmata</a>
            <a href="/why">Par mums</a>
        </nav>

        <div class="site-header__actions">
            <a class="button button--light" href="/todos/create">Jauns uzdevums</a>
            @guest
                <a href="{{ route('login') }}">Pieteikties</a>
                <a href="{{ route('register') }}">Reģistrēties</a>
            @else
                <a href="{{ route('dashboard') }}">Mans konts</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Izrakstīties</button>
                </form>
            @endguest
        </div>
    </div>
</header>