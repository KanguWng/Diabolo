<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Perfil</title>
    @vite(['resources/css/profile.css', 'resources/js/app.js'])
</head>
<body>
<nav class="sticky top-0 bg-[var(--verde)] border-b border-[rgba(0,0,0,0.1)] z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="#" class="flex items-center justify-center h-12">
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
                    <a href="{{ route('profile') }}" class="text-black hover:text-[var(--beige)] transition m-3 !no-underline">Inicio</a>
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
<div class="w-full min-h-screen p-4 md:p-12">
    <div class="w-full min-h-screen bg-white rounded-lg shadow-sm p-6 flex justify-center items-center gap-6">
        <div class="w-[30%] h-full flex flex-col items-center gap-3">
                <span class="mt-1 text-gray-600">
                    <b>{{ $user->name }}</b>
                </span>
                <img src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : asset('storage/default.png') }}" 
                     alt="Foto de Perfil del Usuario" 
                     class="w-[150px] h-[150px] object-cover rounded-full border border-[var(--negro)]"/>
                @if ($user->posts)
                    <span><b>Posts publicados: {{ $user->posts->count()}}</b></span>
                @endif
                @if ($user->comments)
                    <span><b>Comentarios: {{ $user->comments->count()}}</b></span>
                @endif
                @if ($user->inscriptions)
                    <span><b>Inscripciones: {{ $user->inscriptions->count()}}</b></span>
                @endif
                @if ($user->products)
                    <span><b>Productos: {{ $user->products->count()}}</b></span>
                @endif
        </div>
        <!-- Formulario editable -->
        <form action="{{ auth()->id() === $user->id ? route('myprofile.update', $user->id) : '#' }}" 
            method="POST" 
            enctype="multipart/form-data" 
            class="w-[70%] h-full flex flex-col gap-4">
            
            @csrf
            @if(auth()->id() === $user->id)
                @method('PUT')
            @endif

            <div class="flex justify-center items-start gap-3 p-14">
                <div class="flex flex-col gap-3 w-full md:w-1/2">
                    <label class="font-bold text-gray-700" for="username">Usuario:</label>
                    <input type="text" name="username" id="username" value="{{ $user->username }}" 
                        class="border px-3 py-2 rounded w-full" 
                        {{ auth()->id() !== $user->id ? 'readonly' : '' }}>

                    <label class="font-bold text-gray-700" for="email">Email:</label>
                    <input type="email" name="email" id="email" value="{{ $user->email }}" 
                        class="border px-3 py-2 rounded w-full" 
                        {{ auth()->id() !== $user->id ? 'readonly' : '' }}>

                    <label class="font-bold text-gray-700" for="phone">Teléfono:</label>
                    <input type="text" name="phone" id="phone" value="{{ $user->phone }}" 
                        class="border px-3 py-2 rounded w-full" 
                        {{ auth()->id() !== $user->id ? 'readonly' : '' }}>

                    <label class="font-bold text-gray-700" for="description">Descripción:</label>
                    <textarea name="description" id="description" rows="4" 
                            class="border px-3 py-2 rounded w-full" 
                            {{ auth()->id() !== $user->id ? 'readonly' : '' }}>{{ $user->description }}</textarea>
                </div>

                <div class="flex flex-col gap-3 w-full md:w-1/2">
                    @if(auth()->id() === $user->id)
                    <label class="font-bold text-gray-700" for="profile_photo">Foto de Perfil:</label>
                        <input type="file" name="profile_photo" id="profile_photo" class="border px-3 py-2 rounded w-full">
                    @endif

                    @if(auth()->user()->role === 'admin')
                    <span class="font-bold text-gray-700">Rol:</span>
                    <select name="role" class="border px-3 py-2 rounded w-full" {{ auth()->id() !== $user->id ? 'disabled' : '' }}>
                        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>Usuario</option>
                        <option value="business" {{ $user->role === 'business' ? 'selected' : '' }}>Negocio</option>
                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Administrador</option>
                    </select>
                    @endif
                    <span class="font-bold text-gray-700">Fecha de creación:</span>
                    <span class="text-gray-600">{{ $user->created_at }}</span>

                    @if(auth()->id() === $user->id)
                        <button type="submit" class="bg-[var(--verde)] text-black px-4 py-2 rounded hover:bg-black hover:!text-[var(--beige)] transition">
                            Guardar cambios
                        </button>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>
</body>
</html>