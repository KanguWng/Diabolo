<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace</title>
    @vite(['resources/css/profile.css', 'resources/js/app.js'])
</head>

<body class="bg-[#111] text-[var(--beige)] min-h-screen">

<nav class="sticky top-0 z-50 bg-[var(--verde)] border-b-[4px] border-black">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <a href="{{ route('profile') }}" class="flex items-center gap-3 !no-underline text-black">
                <img src="{{ asset('images/DB logo.svg') }}" alt="Logo" class="w-12 h-12">
                <span class="font-black uppercase tracking-[0.2em] hidden sm:block">Diabolo Market</span>
            </a>

            <div class="hidden lg:flex items-center gap-6">
                <a href="{{ route('profile') }}" class="text-black font-bold !no-underline">Inicio</a>
                <a href="{{ route('myprofile.show', auth()->user()->id) }}" class="text-black font-bold !no-underline">Perfil</a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-black font-bold">Log Out</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<main class="relative overflow-hidden">

    <!-- Decoración fondo -->
    <div class="absolute top-20 left-[-80px] w-64 h-64 rounded-full border-[18px] border-[var(--verde)] opacity-20"></div>
    <div class="absolute bottom-20 right-[-100px] w-80 h-80 rounded-full border-[20px] border-[var(--beige)] opacity-10"></div>

    <section class="relative max-w-7xl mx-auto px-4 py-10 md:py-16">

        <!-- HERO -->
        <div class="mb-12 border-[5px] border-[var(--negro)] bg-[var(--beige)] text-black shadow-[10px_10px_0_0_var(--verde)] overflow-hidden">
            <div class="bg-[var(--verde)] border-b-[5px] border-black px-6 py-4 flex flex-wrap justify-between items-center gap-4">
                <span class="inline-block bg-black text-[var(--beige)] px-3 py-1 text-xs font-black uppercase tracking-[0.2em] rotate-[-2deg]">
                    🎪 Backstage Store
                </span>

                <span class="font-black uppercase text-sm tracking-[0.2em]">
                    Material de artistas
                </span>
            </div>

            <div class="px-6 py-8 md:px-10 md:py-12 grid md:grid-cols-[1.2fr_0.8fr] gap-8 items-center">
                <div>
                    <h1 class="text-4xl md:text-6xl font-black uppercase leading-none">
                        Mercado <br>
                        de circo
                    </h1>

                    <p class="mt-5 max-w-2xl text-base md:text-lg font-medium leading-relaxed">
                        Compra y vende material escénico, vestuario, utilería y equipo técnico usado por artistas de la comunidad.
                    </p>
                </div>

                <div class="border-[4px] border-black bg-black text-[var(--beige)] p-5 shadow-[6px_6px_0_0_var(--negro)] rotate-[1deg]">
                    <p class="text-xs font-black uppercase tracking-[0.2em] text-[var(--verde)]">Hoy en pista</p>
                    <p class="mt-2 text-3xl font-black">{{ $products->total() }}</p>
                    <p class="text-sm">productos disponibles</p>
                </div>
            </div>
        </div>

        <!-- PRODUCTOS -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
            @foreach($products as $product)
                @php
                    $cover = $product->images->first();
                @endphp

                <article class="group relative bg-[#1b1b1b] border-[4px] border-[var(--beige)] shadow-[8px_8px_0_0_var(--verde)] overflow-hidden transition duration-500 hover:-translate-y-2 hover:shadow-[12px_12px_0_0_var(--verde)]">

                    <!-- Imagen -->
                    <a href="{{ route('marketplace.show', $product->id) }}" class="block relative h-[360px] overflow-hidden">
                        @if($cover)
                            <img
                                src="{{ asset('storage/' . $cover->image) }}"
                                alt="{{ $product->title }}"
                                class="w-full h-full object-cover transition duration-700 group-hover:scale-110"
                            >
                        @else
                            <div class="w-full h-full bg-[var(--beige)] text-black flex items-center justify-center">
                                <span class="text-5xl">🎪</span>
                            </div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/30 to-transparent"></div>

                        <div class="absolute top-4 right-4 bg-[var(--verde)] text-black border-[3px] border-black px-4 py-2 font-black text-xl shadow-[4px_4px_0_0_black]">
                            {{ number_format($product->price, 0) }}€
                        </div>

                        <div class="absolute bottom-0 left-0 right-0 p-5">
                            <p class="text-[10px] font-black uppercase tracking-[0.25em] text-[var(--verde)]">
                                {{ '@' . $product->user->username }}
                            </p>

                            <h2 class="mt-2 text-2xl font-black uppercase leading-tight text-white">
                                {{ $product->title }}
                            </h2>

                            @if($product->subtitle)
                                <p class="mt-1 text-sm text-gray-300">
                                    {{ $product->subtitle }}
                                </p>
                            @endif
                        </div>
                    </a>

                    <!-- Info -->
                    <div class="p-5">
                        <div class="flex flex-wrap gap-2 mb-4">
                            @if($product->condition)
                                <span class="border-[2px] border-[var(--verde)] text-[var(--verde)] px-2 py-1 text-xs font-black uppercase">
                                    {{ $product->condition }}
                                </span>
                            @endif

                            <span class="border-[2px] border-white/30 text-white/80 px-2 py-1 text-xs font-black uppercase">
                                {{ $product->images->count() }} fotos
                            </span>
                        </div>

                        <p class="text-sm text-gray-300 leading-relaxed">
                            {{ Str::limit($product->description, 130) }}
                        </p>

                        <div class="mt-5 flex items-center justify-between gap-3">
                            <a href="{{ route('marketplace.show', $product->id) }}"
                               class="border-[3px] border-[var(--verde)] bg-[var(--verde)] text-black px-4 py-2 font-black uppercase text-sm !no-underline hover:bg-black hover:text-[var(--verde)] transition">
                                Ver producto
                            </a>

                            @if (auth()->id() == $product->user_id)
                                <div class="flex gap-3 items-center">
                                    <a href="{{ route('marketplace.edit', $product) }}" class="text-[var(--verde)] font-bold !no-underline text-sm">
                                        Editar
                                    </a>

                                    <form action="{{ route('marketplace.destroy', $product) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 font-bold text-sm">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- Empty state -->
        @if($products->count() === 0)
            <div class="border-[5px] border-[var(--verde)] bg-[#1b1b1b] p-10 text-center shadow-[8px_8px_0_0_var(--verde)]">
                <p class="text-5xl mb-4">🤹</p>
                <h2 class="text-3xl font-black uppercase">El mercado está vacío</h2>
                <p class="mt-3 text-gray-300">Todavía no hay productos en la pista.</p>
            </div>
        @endif

        <div class="mt-12 text-black">
            {{ $products->links() }}
        </div>

    </section>
</main>

</body>
</html>