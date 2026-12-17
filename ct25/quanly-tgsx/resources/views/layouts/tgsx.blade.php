
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Quản lý TGSX') - Tiểu đoàn 906</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @include('layouts.partials.tgsx-style')

    @stack('styles')
</head>

<body>

    <div class="tgsx-layout">

        @include('layouts.partials.sidebar')

        <div class="tgsx-workspace">

            @include('layouts.partials.topbar')

            <main class="tgsx-content">

                @isset($header)
                    {{ $header }}
                @endisset

                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset

            </main>

            @include('layouts.partials.footer')

        </div>

    </div>

    @stack('scripts')

</body>
</html>
