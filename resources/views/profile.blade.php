@extends('layouts.layout')

@section('title','Inicio')

@section('leftSidebar')
<div class="h-full flex flex-col gap-4">
    <div class="border-[4px] border-[var(--negro)] bg-[var(--beige)] shadow-[6px_6px_0_0_var(--negro)] rotate-[-1deg]">
        <div class="border-b-[4px] border-[var(--negro)] bg-[var(--verde)] px-4 py-3">
            <p class="text-xs font-black uppercase tracking-[0.22em]">Tu perfil</p>
        </div>

        <div class="p-5 flex flex-col items-center text-center gap-3">
            <h2 class="text-xl font-black uppercase">
                <a href="{{ route('myprofile.show', auth()->user()->id) }}" class="text-black text-decoration-none">
                    {{ $authUser->username }}
                </a>
            </h2>

            <img
                src="{{ $authUser->profile_photo ? asset('storage/' . $authUser->profile_photo) : asset('storage/default.jpg') }}"
                alt="Foto de Perfil del Usuario"
                class="w-20 h-20 object-cover rounded-full border-[3px] border-[var(--negro)] bg-white"
            />

            <p class="text-sm leading-relaxed">{{ $authUser->description }}</p>

            <a href="mailto:{{ $authUser->email }}" class="text-sm font-semibold text-black no-underline break-all">
                {{ $authUser->email }}
            </a>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="flex flex-col gap-4">

    <!-- CABECERA ACCIONES -->
    <div class="border-[4px] border-[var(--negro)] bg-white shadow-[6px_6px_0_0_var(--negro)]">
        <div class="border-b-[4px] border-[var(--negro)] bg-[var(--verde)] px-5 py-4">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div>
                    <p class="text-[10px] sm:text-xs font-black uppercase tracking-[0.22em]">Dashboard</p>
                    <h1 class="text-2xl sm:text-3xl font-black uppercase leading-none mt-2">
                        Inicio
                    </h1>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button
                        class="border-[3px] border-[var(--negro)] bg-[var(--beige)] text-black font-black uppercase px-4 py-2 hover:bg-[var(--negro)] hover:text-[var(--beige)] transition"
                        onclick="document.getElementById('createPostModal').classList.remove('hidden')">
                        Crear post
                    </button>

                    @if(auth()->user()->role === 'business' || auth()->user()->role === 'admin')
                    <button
                        class="border-[3px] border-[var(--negro)] bg-[var(--beige)] text-black font-black uppercase px-4 py-2 hover:bg-[var(--negro)] hover:text-[var(--beige)] transition"
                        onclick="document.getElementById('createPostModal2').classList.remove('hidden')">
                        Crear oferta
                    </button>
                    @endif
                </div>
            </div>
        </div>

        <div class="px-5 py-4 bg-[var(--beige)]">
            <p class="text-sm sm:text-base font-medium">
                Explora publicaciones, comenta, conecta con otros perfiles y consulta ofertas activas.
            </p>
        </div>
    </div>

    <!-- Modal Crear Post -->
    <div id="createPostModal" class="fixed inset-0 flex items-center justify-center bg-black/60 hidden z-50 p-4">
        <div class="bg-white border-[4px] border-[var(--negro)] shadow-[8px_8px_0_0_var(--negro)] w-full max-w-lg p-6 relative">
            <button class="absolute top-3 right-3 text-2xl font-bold" onclick="document.getElementById('createPostModal').classList.add('hidden')">&times;</button>

            <form action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.22em] mb-1">Nuevo post</p>
                    <h2 class="text-2xl font-black uppercase">Crear publicación</h2>
                </div>

                <div>
                    <label for="title" class="block font-black uppercase text-xs mb-2">Título</label>
                    <input type="text" name="title" id="title" class="w-full border-[3px] border-[var(--negro)] bg-[var(--beige)] px-3 py-2 outline-none focus:bg-white">
                </div>

                <div>
                    <label for="description" class="block font-black uppercase text-xs mb-2">Descripción</label>
                    <textarea name="description" id="description" rows="4" class="w-full border-[3px] border-[var(--negro)] bg-[var(--beige)] px-3 py-2 outline-none focus:bg-white" placeholder="Escribe tu post..."></textarea>
                </div>

                <div>
                    <label for="images" class="block font-black uppercase text-xs mb-2">Imagenes</label>
                    <input type="file" name="images[]" id="images" class="w-full border-[3px] border-[var(--negro)] bg-[var(--beige)] px-3 py-2 outline-none focus:bg-white" multiple>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" class="border-[3px] border-[var(--negro)] bg-gray-200 px-4 py-2 font-black uppercase" onclick="document.getElementById('createPostModal').classList.add('hidden')">Cancelar</button>
                    <button type="submit" class="border-[3px] border-[var(--negro)] bg-[var(--verde)] px-4 py-2 font-black uppercase hover:bg-[var(--negro)] hover:text-[var(--beige)] transition">Publicar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Crear Oferta -->
    <div id="createPostModal2" class="fixed inset-0 flex items-center justify-center bg-black/60 hidden z-50 p-4">
        <div class="bg-white border-[4px] border-[var(--negro)] shadow-[8px_8px_0_0_var(--negro)] w-full max-w-lg p-6 relative">
            <button class="absolute top-3 right-3 text-2xl font-bold" onclick="document.getElementById('createPostModal2').classList.add('hidden')">&times;</button>

            <form action="{{ route('job.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.22em] mb-1">Nueva oferta</p>
                    <h2 class="text-2xl font-black uppercase">Crear trabajo</h2>
                </div>

                <div>
                    <label for="title" class="block font-black uppercase text-xs mb-2">Título</label>
                    <input type="text" name="title" id="title" class="w-full border-[3px] border-[var(--negro)] bg-[var(--beige)] px-3 py-2 outline-none focus:bg-white">
                </div>

                <div>
                    <label for="description" class="block font-black uppercase text-xs mb-2">Descripción</label>
                    <textarea name="description" id="description" rows="4" class="w-full border-[3px] border-[var(--negro)] bg-[var(--beige)] px-3 py-2 outline-none focus:bg-white"></textarea>
                </div>

                <div>
                    <label for="location" class="block font-black uppercase text-xs mb-2">Ubicación</label>
                    <input type="text" name="location" class="w-full border-[3px] border-[var(--negro)] bg-[var(--beige)] px-3 py-2 outline-none focus:bg-white">
                </div>

                <div>
                    <label for="formation" class="block font-black uppercase text-xs mb-2">Formación</label>
                    <input type="text" name="formation" class="w-full border-[3px] border-[var(--negro)] bg-[var(--beige)] px-3 py-2 outline-none focus:bg-white">
                </div>

                <div>
                    <label for="abilities" class="block font-black uppercase text-xs mb-2">Habilidades</label>
                    <input type="text" name="abilities" class="w-full border-[3px] border-[var(--negro)] bg-[var(--beige)] px-3 py-2 outline-none focus:bg-white">
                </div>

                <div>
                    <label for="salary" class="block font-black uppercase text-xs mb-2">Salario</label>
                    <input type="number" name="salary" class="w-full border-[3px] border-[var(--negro)] bg-[var(--beige)] px-3 py-2 outline-none focus:bg-white">
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" class="border-[3px] border-[var(--negro)] bg-gray-200 px-4 py-2 font-black uppercase" onclick="document.getElementById('createPostModal2').classList.add('hidden')">Cancelar</button>
                    <button type="submit" class="border-[3px] border-[var(--negro)] bg-[var(--verde)] px-4 py-2 font-black uppercase hover:bg-[var(--negro)] hover:text-[var(--beige)] transition">Publicar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- FEED -->
    @foreach ($posts as $post)
    <article class="border-[4px] border-[var(--negro)] bg-white shadow-[6px_6px_0_0_var(--negro)] {{ $post->user->role === 'admin' ? 'rotate-[-1deg]' : '' }}">
        <div class="border-b-[4px] border-[var(--negro)] bg-[var(--beige)] px-5 py-4">
            <div class="flex flex-wrap items-center gap-3">
                <img src="{{ $post->user->profile_photo ? asset('storage/' . $post->user->profile_photo) : asset('storage/default.jpg') }}" alt="Foto de Perfil del Usuario" class="w-12 h-12 rounded-full object-cover border-[3px] border-[var(--negro)] bg-white">

                <div class="flex-1 min-w-[200px]">
                    <p class="font-black text-sm uppercase tracking-wide mb-1">
                        <a href="{{ route('artist.profile', $post->user->id) }}">{{ $post->user->username }}</a>
                    </p>
                    <h3 class="text-xl font-black uppercase">{{ $post->title }}</h3>
                </div>

                @if (auth()->id() == $post->user_id)
                <div class="flex items-center gap-3">
                    <a href="{{ route('post.edit', $post) }}" class="text-sm font-black uppercase !no-underline">Editar</a>
                    <form action="{{ route('post.destroy', $post) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm font-black uppercase text-red-800">Eliminar</button>
                    </form>
                </div>
                @endif
            </div>
        </div>

        <div class="p-5">
            @if($post->images->count() > 0)
                <div class="mb-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($post->images as $image)
                            <img src="{{ asset('storage/' . $image->image) }}" alt="post image" class="w-full h-auto border-[3px] border-[var(--negro)] object-cover bg-[var(--beige)]">
                        @endforeach
                    </div>
                </div>
            @endif

            <p class="text-base leading-relaxed">{{ $post->description }}</p>
            <p class="mt-4 text-sm font-semibold">Publicado: {{ $post->created_at }}</p>

            <div class="mt-4 flex items-center gap-4">
                <div class="icon-comment relative inline-flex items-center justify-center cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 0 1-.923 1.785A5.969 5.969 0 0 0 6 21c1.282 0 2.47-.402 3.445-1.087.81.22 1.668.337 2.555.337Z" />
                    </svg>
                    <span class="absolute text-[11px] font-bold">
                        {{ $post->comments->count() }}
                    </span>
                </div>

                <div class="icon-like relative inline-flex items-center justify-center cursor-pointer" data-post="{{ $post->id }}">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        fill="{{ $post->likes->where('user_id', auth()->id())->count() ? 'red' : 'none' }}"
                        viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                    </svg>
                    <span class="absolute text-[9px] font-bold">
                        {{ $post->likes->count() }}
                    </span>
                </div>
            </div>

            <div class="mt-5 border-t-[3px] border-[var(--negro)] pt-4 flex flex-col gap-4">
                @foreach ($post->comments as $comment)
                <div class="flex items-start gap-3">
                    <div class="flex-1">
                        <p class="font-black text-sm">
                            <a href="{{ route('artist.profile', $comment->user->id) }}">{{ $comment->user->username }}</a> ha comentado:
                        </p>
                        <p>{{ $comment->content }}</p>
                        <p class="text-xs mt-1">{{ $comment->created_at }}</p>
                    </div>

                    @if (auth()->id() == $comment->user_id)
                    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-800 text-sm font-black uppercase">Eliminar</button>
                    </form>
                    @endif
                </div>
                @endforeach

                <form action="{{ route('comments.create') }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    <input type="text" name="comment" placeholder="Escribe un comentario..." class="flex-1 border-[3px] border-[var(--negro)] bg-[var(--beige)] px-3 py-2 outline-none focus:bg-white" />
                    <input type="hidden" name="post_id" value="{{ $post->id }}">
                    <button type="submit" class="border-[3px] border-[var(--negro)] bg-[var(--verde)] p-3 hover:bg-[var(--negro)] hover:text-[var(--beige)] transition">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </article>
    @endforeach
</div>
@endsection

@section('rightSidebar')
<div class="flex flex-col gap-4">
    @foreach ($jobs as $job)
    <div class="border-[4px] border-[var(--negro)] bg-white shadow-[6px_6px_0_0_var(--negro)] rotate-[1deg]">
        <div class="border-b-[4px] border-[var(--negro)] bg-[var(--beige)] px-4 py-3">
            <div class="flex items-center gap-3">
                <img src="{{ $job->user->profile_photo ? asset('storage/' . $job->user->profile_photo) : asset('storage/default.jpg') }}" alt="Foto de Perfil del Usuario" class="w-11 h-11 rounded-full object-cover border-[3px] border-[var(--negro)] bg-white"/>
                <p class="font-black text-sm leading-tight">
                    <<a href="{{ route('artist.profile', $job->user->id) }}">{{ $job->user->username }}</a> ha publicado esta oferta
                </p>
            </div>
        </div>

        <div class="p-4 flex flex-col gap-2">
            <p class="text-sm font-semibold">{{ $job->inscriptions()->count() }} inscritos</p>
            <p class="text-lg font-black uppercase">{{ $job->title }}</p>
            <p>{{ $job->description }}</p>
            <p><span class="font-black">Ubicación:</span> {{ $job->location }}</p>
            <p><span class="font-black">Salario:</span> {{ $job->salary }} €</p>
            <p><span class="font-black">Formación:</span> {{ $job->formation }}</p>
            <p><span class="font-black">Habilidades:</span> {{ $job->abilities }}</p>
            <p class="text-sm"><span class="font-black">Publicado:</span> {{ $job->created_at }}</p>

            @if (auth()->id() == $job->user_id)
            <a href="{{ route('job.edit', $job) }}" class="text-sm font-black uppercase !no-underline">Editar</a>
            <form action="{{ route('job.destroy', $job) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-800 text-sm font-black uppercase">Eliminar</button>
            </form>
            @endif

            @php
                $applied = \App\Models\OfferInscription::where('job_id', $job->id)
                                                    ->where('user_id', auth()->id())
                                                    ->exists();
            @endphp

            <form action="{{ route('job.apply', $job->id) }}" method="POST">
                @csrf
                <button type="submit"
                    class="border-[3px] border-[var(--negro)] bg-[var(--verde)] text-black px-3 py-2 font-black uppercase hover:bg-[var(--negro)] hover:text-[var(--beige)] transition"
                    @if($applied) disabled @endif>
                    {{ $applied ? 'Inscrito' : 'Inscribirse' }}
                </button>
            </form>

            <div x-data="{ openInscritos: false }">
                @if (auth()->id() == $job->user_id)
                    <button @click="openInscritos = true" class="text-sm font-black uppercase text-blue-700">
                        Ver inscritos
                    </button>
                @endif

                <div x-show="openInscritos"
                    x-transition
                    x-cloak
                    @click.outside="openInscritos = false"
                    class="fixed inset-0 flex items-center justify-center bg-black/60 z-50 p-4">
                    <div class="bg-white border-[4px] border-[var(--negro)] shadow-[8px_8px_0_0_var(--negro)] w-full max-w-lg p-6 relative">
                        <button @click="openInscritos = false" class="absolute top-3 right-3 text-2xl font-bold">
                            &times;
                        </button>

                        <h2 class="text-2xl font-black uppercase mb-4">Usuarios inscritos</h2>

                        @if ($job->inscriptions->isEmpty())
                            <p>No hay usuarios inscritos aún.</p>
                        @else
                            <ul class="divide-y divide-gray-300">
                                @foreach ($job->inscriptions as $inscription)
                                    <li class="py-2 flex justify-between items-center gap-3">
                                        <span>{{ $inscription->user->name }} ({{ $inscription->user->email }})</span>
                                        <span class="text-gray-500 text-sm">Estado: {{ ucfirst($inscription->state) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>

            <a href="{{ route('job.show', $job->id) }}" class="mt-2 border-[3px] border-[var(--negro)] bg-[var(--beige)] text-center px-3 py-2 font-black uppercase text-black no-underline hover:bg-[var(--negro)] hover:text-[var(--beige)] transition">
                Ver oferta
            </a>
        </div>
    </div>
    @endforeach
</div>
@endsection