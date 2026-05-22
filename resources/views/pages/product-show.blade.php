<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->title }}</title>
    @vite(['resources/css/profile.css', 'resources/js/app.js'])
</head>

<body class="bg-[#111] text-[var(--beige)] min-h-screen">

<nav class="sticky top-0 z-50 bg-[var(--verde)] border-b-[4px] border-black">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <a href="{{ route('marketplace.index') }}" class="flex items-center gap-3 !no-underline text-black">
                <img src="{{ asset('images/DB logo.svg') }}" alt="Logo" class="w-12 h-12">
                <span class="font-black uppercase tracking-[0.2em] hidden sm:block">Volver al Market</span>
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
    <div class="absolute top-24 left-[-100px] w-72 h-72 rounded-full border-[20px] border-[var(--verde)] opacity-20"></div>
    <div class="absolute bottom-20 right-[-120px] w-96 h-96 rounded-full border-[24px] border-[var(--beige)] opacity-10"></div>

    <section class="relative max-w-7xl mx-auto px-4 py-10 md:py-16">

        <div class="mb-8">
            <a href="{{ route('marketplace.index') }}" class="inline-block border-[3px] border-[var(--verde)] text-[var(--verde)] px-4 py-2 font-black uppercase text-sm !no-underline hover:bg-[var(--verde)] hover:text-black transition">
                ← Volver
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-[1.15fr_0.85fr] gap-10 items-start">

            <!-- GALERÍA -->
            <div class="border-[5px] border-[var(--beige)] bg-[#1b1b1b] shadow-[10px_10px_0_0_var(--verde)] p-4">
                @if($product->images->count() > 0)
                    @php
                        $mainImage = $product->images->first();
                    @endphp

                    <div class="relative h-[420px] md:h-[620px] overflow-hidden border-[4px] border-black bg-black">
                        <img
                            src="{{ asset('storage/' . $mainImage->image) }}"
                            alt="{{ $product->title }}"
                            class="w-full h-full object-cover"
                        >

                        <div class="absolute top-4 left-4 bg-[var(--verde)] text-black border-[3px] border-black px-4 py-2 font-black uppercase shadow-[4px_4px_0_0_black] rotate-[-2deg]">
                            🎪 Producto escénico
                        </div>

                        <div class="absolute bottom-4 right-4 bg-black text-[var(--verde)] border-[3px] border-[var(--verde)] px-5 py-3 font-black text-3xl shadow-[4px_4px_0_0_var(--verde)]">
                            {{ number_format($product->price, 0) }}€
                        </div>
                    </div>

                    @if($product->images->count() > 1)
                        <div class="mt-4 grid grid-cols-3 md:grid-cols-4 gap-3">
                            @foreach($product->images as $image)
                                <img
                                    src="{{ asset('storage/' . $image->image) }}"
                                    alt="{{ $product->title }}"
                                    class="w-full h-28 object-cover border-[3px] border-[var(--beige)] bg-black"
                                >
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="h-[500px] flex items-center justify-center bg-[var(--beige)] text-black border-[4px] border-black">
                        <div class="text-center">
                            <p class="text-6xl mb-4">🤹</p>
                            <p class="font-black uppercase text-2xl">Sin imágenes</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- INFO -->
            <aside class="lg:sticky lg:top-24">
                <div class="border-[5px] border-[var(--beige)] bg-[#1b1b1b] shadow-[10px_10px_0_0_var(--verde)] overflow-hidden">

                    <div class="bg-[var(--verde)] text-black border-b-[5px] border-black px-6 py-5">
                        <p class="text-xs font-black uppercase tracking-[0.25em]">
                            {{ '@' . $product->user->username }}
                        </p>

                        <h1 class="mt-3 text-4xl md:text-5xl font-black uppercase leading-none">
                            {{ $product->title }}
                        </h1>

                        @if($product->subtitle)
                            <p class="mt-3 text-lg font-bold">
                                {{ $product->subtitle }}
                            </p>
                        @endif
                    </div>

                    <div class="p-6">
                        <div class="flex flex-wrap gap-3 mb-6">
                            @if($product->condition)
                                <span class="border-[3px] border-[var(--verde)] text-[var(--verde)] px-3 py-1 text-xs font-black uppercase">
                                    {{ $product->condition }}
                                </span>
                            @endif

                            <span class="border-[3px] border-white/30 text-white/80 px-3 py-1 text-xs font-black uppercase">
                                {{ $product->images->count() }} fotos
                            </span>

                            <span class="border-[3px] border-white/30 text-white/80 px-3 py-1 text-xs font-black uppercase">
                                {{ $product->created_at->format('d/m/Y') }}
                            </span>
                        </div>

                        <div class="border-l-[5px] border-[var(--verde)] pl-5">
                            <p class="text-gray-200 leading-relaxed text-base md:text-lg whitespace-pre-line">
                                {{ $product->description }}
                            </p>
                        </div>

                        <div class="mt-8 border-[4px] border-[var(--verde)] bg-black p-5">
                            <p class="text-xs font-black uppercase tracking-[0.2em] text-[var(--verde)]">
                                Precio
                            </p>
                            <p class="mt-2 text-5xl font-black text-white">
                                {{ number_format($product->price, 2) }}€
                            </p>
                        </div>

                        <div class="mt-8 flex flex-col gap-3">
                            <a href="{{ route('myprofile.show', $product->user->id) }}"
                               class="text-center border-[3px] border-[var(--verde)] bg-[var(--verde)] text-black px-5 py-3 font-black uppercase !no-underline hover:bg-black hover:text-[var(--verde)] transition">
                                Ver vendedor
                            </a>

                            @if (auth()->id() == $product->user_id)
                                <a href="{{ route('marketplace.edit', $product) }}"
                                   class="text-center border-[3px] border-[var(--beige)] text-[var(--beige)] px-5 py-3 font-black uppercase !no-underline hover:bg-[var(--beige)] hover:text-black transition">
                                    Editar producto
                                </a>

                                <form action="{{ route('marketplace.destroy', $product) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full border-[3px] border-red-500 text-red-400 px-5 py-3 font-black uppercase hover:bg-red-500 hover:text-white transition">
                                        Eliminar producto
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mt-6 border-[4px] border-[var(--verde)] bg-[var(--beige)] text-black p-5 shadow-[6px_6px_0_0_var(--verde)] rotate-[-1deg]">
                    <p class="text-xs font-black uppercase tracking-[0.2em]">Nota de pista</p>
                    <p class="mt-2 text-sm font-medium">
                        Revisa el estado del producto y contacta con el vendedor antes de cerrar cualquier compra.
                    </p>
                </div>
            </aside>

        </div>
    </section>
</main>

</body>
</html>