{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'locArena – Booking Lapangan Olahraga')</title>
    <meta name="description" content="@yield('meta_description', 'Cari dan pesan lapangan olahraga favoritmu.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
        rel="stylesheet">
    @stack('styles')
</head>

<body class="flex min-h-screen flex-col">
    @include('components.navbar')

    <main class="flex-1">
        @if (!request()->routeIs('home') && (session('status') || session('error')))
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                @if (session('status'))
                    <x-alert type="success" :message="session('status')" />
                @endif
                @if (session('error'))
                    <x-alert type="error" :message="session('error')" />
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>

</html>
