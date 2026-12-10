<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <title>{{ $title ?? 'Uzdevumi un dienasgrāmata' }}</title>
</head>
<body>
    <x-navigation />
    <main class="site-main">
        {{ $slot }}
    </main>
</body>
</html>