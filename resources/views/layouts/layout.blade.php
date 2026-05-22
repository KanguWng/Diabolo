<!DOCTYPE html>

<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <title>{{ config('app.name', 'Diabolo') }}</title>
    @vite(['resources/css/profile.css', 'resources/js/app.js'])
</head>
<body style="font-family: 'Inter', sans-serif;">
<main class="container-fluid d-flex flex-column min-vh-100 p-0">
<!-- NAVBAR -->
<nav class="sticky top-0 bg-[var(--verde)] border-b border-[rgba(0,0,0,0.1)] z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('profile') }}" class="flex items-center justify-center h-12">
                    <img src="{{ asset('images/DB logo.svg') }}" alt="Logo" class="w-12 h-12" id="diaboloLogo"/>
                </a>
            </div>

            <!-- Buscador (solo en lg+) -->
            <div class="hidden lg:flex flex-grow mx-4">
                <form class="flex w-full max-w-md gap-3" role="search" action="{{ route('profile') }}" method="GET">
                    <input 
                        type="search" 
                        name="q" 
                        placeholder="Buscar" 
                        value="{{ request('q') }}" 
                        class="w-full px-3 py-2 border border-black rounded-lg focus:outline-none" 
                    />
                    <select name="sort" class="px-3 py-2 border border-black rounded-lg focus:outline-none">
                        <option value="recent" {{ request('sort') == 'recent' ? 'selected' : '' }}>Más recientes</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Más antiguos</option>
                        <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>A-Z (Título)</option>
                        <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Z-A (Título)</option>
                    </select>
                    <button type="submit" class="px-3 py-2.5 border border-black text-[var(--negro)] bg-[var(--verde)] !rounded-lg hover:bg-[var(--negro)] hover:text-[var(--beige)] transition duration-300">
                        Buscar
                    </button>
                </form>
            </div>

            <!-- Menú móvil + links -->
            <div class="flex items-center">
                <!-- Botón hamburguesa -->
                <div x-data="{ open: false }" class="lg:hidden">
                    <button @click="open = !open" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-black ">
                        <svg class="w-6 h-6" x-show="!open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg class="w-6 h-6" x-show="open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>

                    <!-- Menú móvil -->
                    <div x-show="open" @click.away="open = false" class="absolute right-4 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg py-1">
                        <a href="#diabolo" class="block px-4 py-2 ">Inicio</a>
                        <div x-data="{ dropdown: false }" class="relative">
                                <a href="#social" class="block px-4 py-2 ">Social</a>
                                <a href="#empleo" class="block px-4 py-2 ">Empleo</a>
                                @if(auth()->user()->role === 'admin')
                                <a href="{{ route('admin.general') }}" class="block px-4 py-2 ">Admin</a>
                                @endif
                        </div>
                        <a href="{{ route('logout') }}" class="block px-4 py-2 ">Log Out</a>
                    </div>
                </div>

                <!-- Links desktop -->
                <div class="hidden lg:flex lg:items-center lg:space-x-6">
                    <a href="#diabolo" class="text-black hover:text-[var(--beige)] transition m-3 !no-underline">Inicio</a>
                    <a href="{{ route('myprofile.show', auth()->user()->id) }}" class="text-black hover:text-[var(--beige)] transition m-3 !no-underline">Perfil</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-[var(--negro)]">Log Out</button>
                    </form>
                    <a href="{{ route('marketplace.index') }}" class="px-3 text-black">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                    </a>
                    

                </div>
            </div>

        </div>
    </div>
</nav>

<!-- CONTENIDO PRINCIPAL -->
<div id="diabolo" class="container mt-4 flex-grow-1">
    <div class="row g-3">

        <!-- SIDEBAR IZQUIERDA -->
        <aside class="col-lg-3">
            <div class="position-sticky top-[90px]" style="top: 90px;">
                @yield('leftSidebar')
            </div>
        </aside>

        <!-- FEED CENTRAL -->
        <section id="social" class="col-lg-5">
            @yield('content')
        </section>

        <!-- SIDEBAR DERECHA -->
        <aside id="empleo" class="col-lg-4">
            @yield('rightSidebar')
        </aside>

    </div>
</div>

<!-- FOOTER -->
<footer class="bg-white border-top text-center py-3 mt-auto">
    <small>© <?php echo date('Y'); ?> {{ config('app.name', 'Diabolo') }}</small>
</footer>


</main>

</body>
</html>
