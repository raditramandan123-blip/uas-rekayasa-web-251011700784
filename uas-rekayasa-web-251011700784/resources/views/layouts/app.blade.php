<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Informasi UNPAM</title>

    {{-- CSS Bootstrap diambil dari FILE LOKAL (public/assets), bukan CDN/internet --}}
    <link rel="stylesheet" href="{{ asset('assets/bootstrap.min.css') }}">
</head>

<body class="bg-light d-flex flex-column min-vh-100">
    @include('partials.header')

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- JS Bootstrap diambil dari FILE LOKAL (public/assets), bukan CDN/internet --}}
    <script src="{{ asset('assets/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
