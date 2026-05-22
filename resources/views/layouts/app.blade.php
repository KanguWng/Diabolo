<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @hasSection('title')
            @yield('title') | {{ config('app.name', 'Diabolo') }}
        @else
            {{ config('app.name', 'Diabolo') }}
        @endif
    </title>

    <!-- Vite: compila y sirve CSS y JS desde resources/ -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="font-family: 'Inter', sans-serif;">
    <main class="container-fluid" style="display:grid; min-height:100vh; grid-template-rows: auto 1fr auto; --bs-gutter-x:0;">
        @yield('content')
    </main>
</body>
</html>
