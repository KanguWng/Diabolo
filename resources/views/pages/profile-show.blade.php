@extends('layouts.layout')

@section('title', $user->username)

@section('leftSidebar')
<div class="border-[4px] border-[var(--negro)] bg-[var(--beige)] shadow-[6px_6px_0_0_var(--negro)]">
    <div class="border-b-[4px] border-[var(--negro)] bg-[var(--verde)] px-4 py-3">
        <p class="text-xs font-black uppercase tracking-[0.22em]">Perfil</p>
    </div>

    <div class="p-5 flex flex-col items-center text-center gap-3">
        <img
            src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : asset('storage/default.jpg') }}"
            class="w-24 h-24 rounded-full object-cover border-[4px] border-[var(--negro)] bg-white"
            alt="{{ $user->username }}"
        >

        <h2 class="text-2xl font-black uppercase">{{ $user->username }}</h2>

        <span class="border-[3px] border-[var(--negro)] bg-[var(--verde)] px-3 py-1 font-black uppercase text-xs">
            {{ $user->role }}
        </span>

        @if(auth()->id() === $user->id)
            <a href="{{ route('myprofile.edit', $user->id) }}"
               class="mt-3 border-[3px] border-[var(--negro)] bg-white px-4 py-2 font-black uppercase text-black !no-underline hover:bg-[var(--negro)] hover:text-[var(--beige)] transition">
                Editar perfil
            </a>
        @endif
    </div>
</div>
@endsection

@section('content')
<div class="flex flex-col gap-6">

    <!-- HERO PERFIL -->
    <section class="border-[5px] border-[var(--negro)] bg-white shadow-[8px_8px_0_0_var(--negro)] overflow-hidden">
        <div class="relative h-56 md:h-72 bg-[var(--verde)] border-b-[5px] border-[var(--negro)] overflow-hidden">
            @if($user->banner)
                <img src="{{ asset('storage/' . $user->banner) }}" class="w-full h-full object-cover" alt="Banner">
                <div class="absolute inset-0 bg-black/30"></div>
            @else
                <div class="absolute inset-0 bg-[repeating-linear-gradient(-45deg,#111_0_16px,#b7cf39_16px_32px)] opacity-90"></div>
            @endif

            <div class="absolute top-5 left-5 border-[3px] border-black bg-[var(--beige)] px-4 py-2 font-black uppercase text-xs tracking-[0.2em] rotate-[-2deg]">
                🎪 Artista Diabolo
            </div>
        </div>

        <div class="relative px-5 md:px-8 pb-8">
            <div class="-mt-16 flex flex-col md:flex-row md:items-end gap-5">
                <img
                    src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : asset('storage/default.jpg') }}"
                    class="w-32 h-32 rounded-full object-cover border-[5px] border-[var(--negro)] bg-white shadow-[5px_5px_0_0_var(--negro)]"
                    alt="{{ $user->username }}"
                >

                <div class="flex-1">
                    <p class="text-xs font-black uppercase tracking-[0.25em] text-[var(--verde)]">
                        {{ '@' . $user->username }}
                    </p>

                    <h1 class="text-4xl md:text-5xl font-black uppercase leading-none">
                        {{ $user->name }}
                    </h1>

                    <p class="mt-3 text-base leading-relaxed max-w-3xl">
                        {{ $user->description ?? 'Este usuario todavía no ha añadido una descripción.' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- FORMACIÓN Y HABILIDADES -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="border-[4px] border-[var(--negro)] bg-[var(--beige)] shadow-[6px_6px_0_0_var(--negro)] p-5">
            <p class="text-xs font-black uppercase tracking-[0.22em] mb-3">Formación</p>
            <p class="text-lg font-medium leading-relaxed">
                {{ $user->formation ?? 'Sin formación añadida.' }}
            </p>
        </div>

        <div class="border-[4px] border-[var(--negro)] bg-white shadow-[6px_6px_0_0_var(--negro)] p-5">
            <p class="text-xs font-black uppercase tracking-[0.22em] mb-3">Habilidades</p>
            <p class="text-lg font-medium leading-relaxed">
                {{ $user->abilities ?? 'Sin habilidades añadidas.' }}
            </p>
        </div>
    </section>

    <!-- POSTS -->
    <section>
        <div class="border-[4px] border-[var(--negro)] bg-[var(--verde)] px-5 py-4 shadow-[6px_6px_0_0_var(--negro)] mb-5">
            <h2 class="text-2xl font-black uppercase">Publicaciones</h2>
        </div>

        <div class="grid grid-cols-1 gap-5">
            @forelse($user->posts as $post)
                <article class="border-[4px] border-[var(--negro)] bg-white shadow-[6px_6px_0_0_var(--negro)]">
                    <div class="p-5">
                        <h3 class="text-xl font-black uppercase">{{ $post->title }}</h3>

                        @if($post->images->count() > 0)
                            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($post->images as $image)
                                    <img src="{{ asset('storage/' . $image->image) }}" class="w-full h-64 object-cover border-[3px] border-[var(--negro)]">
                                @endforeach
                            </div>
                        @endif

                        <p class="mt-4 leading-relaxed">{{ $post->description }}</p>

                        <div class="mt-4 flex gap-4 text-sm font-black uppercase">
                            <span>{{ $post->comments->count() }} comentarios</span>
                            <span>{{ $post->likes->count() }} likes</span>
                        </div>
                    </div>
                </article>
            @empty
                <div class="border-[4px] border-[var(--negro)] bg-white p-6 text-center shadow-[6px_6px_0_0_var(--negro)]">
                    <p class="font-black uppercase">Este usuario todavía no ha publicado posts.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- PRODUCTOS -->
    <section>
        <div class="border-[4px] border-[var(--negro)] bg-[var(--verde)] px-5 py-4 shadow-[6px_6px_0_0_var(--negro)] mb-5">
            <h2 class="text-2xl font-black uppercase">Productos en venta</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @forelse($user->products as $product)
                @php $cover = $product->images->first(); @endphp

                <article class="group border-[4px] border-[var(--negro)] bg-[#1b1b1b] text-[var(--beige)] shadow-[6px_6px_0_0_var(--verde)] overflow-hidden">
                    <a href="{{ route('marketplace.show', $product->id) }}" class="block !no-underline text-inherit">
                        <div class="relative h-72 overflow-hidden bg-black">
                            @if($cover)
                                <img src="{{ asset('storage/' . $cover->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-5xl bg-[var(--beige)] text-black">🎪</div>
                            @endif

                            <div class="absolute top-4 right-4 bg-[var(--verde)] text-black border-[3px] border-black px-4 py-2 font-black">
                                {{ number_format($product->price, 0) }}€
                            </div>
                        </div>

                        <div class="p-5">
                            <p class="text-xs font-black uppercase tracking-[0.2em] text-[var(--verde)]">
                                {{ $product->condition }}
                            </p>
                            <h3 class="mt-2 text-2xl font-black uppercase">{{ $product->title }}</h3>
                            <p class="mt-2 text-sm text-gray-300">{{ \Illuminate\Support\Str::limit($product->description, 100) }}</p>
                        </div>
                    </a>
                </article>
            @empty
                <div class="border-[4px] border-[var(--negro)] bg-white text-black p-6 text-center shadow-[6px_6px_0_0_var(--negro)]">
                    <p class="font-black uppercase">Este usuario no tiene productos publicados.</p>
                </div>
            @endforelse
        </div>
    </section>

</div>
@endsection

@section('rightSidebar')
<div class="flex flex-col gap-4">

    <div class="border-[4px] border-[var(--negro)] bg-[var(--beige)] shadow-[6px_6px_0_0_var(--negro)] p-5">
        <p class="text-xs font-black uppercase tracking-[0.22em]">Resumen</p>

        <div class="mt-4 grid grid-cols-2 gap-3">
            <div class="bg-white border-[3px] border-[var(--negro)] p-3 text-center">
                <p class="text-2xl font-black">{{ $user->posts->count() }}</p>
                <p class="text-xs font-black uppercase">Posts</p>
            </div>

            <div class="bg-white border-[3px] border-[var(--negro)] p-3 text-center">
                <p class="text-2xl font-black">{{ $user->products->count() }}</p>
                <p class="text-xs font-black uppercase">Productos</p>
            </div>
        </div>
    </div>

    @if($user->role === 'business' || $user->role === 'admin')
        <div class="border-[4px] border-[var(--negro)] bg-white shadow-[6px_6px_0_0_var(--negro)] p-5">
            <p class="text-xs font-black uppercase tracking-[0.22em] mb-4">Ofertas</p>

            @forelse($user->jobs as $job)
                <div class="border-b-[3px] border-[var(--negro)] pb-3 mb-3">
                    <h3 class="font-black uppercase">{{ $job->title }}</h3>
                    <p class="text-sm">{{ $job->location }}</p>
                    <p class="text-sm font-bold">{{ $job->salary }} €</p>
                    <a href="{{ route('job.show', $job->id) }}" class="text-sm font-black uppercase !no-underline">Ver oferta</a>
                </div>
            @empty
                <p class="text-sm">Sin ofertas activas.</p>
            @endforelse
        </div>
    @endif

</div>
@endsection