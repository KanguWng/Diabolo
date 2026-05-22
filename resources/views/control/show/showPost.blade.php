@extends('layouts.admin')

@section('title', 'Detalles de Post')

@section('content')
<div class="w-full h-full p-4 md:p-12">
    <div class="w-full bg-white rounded-lg shadow-sm p-6 flex justify-center">

        <div class="w-full flex justify-between gap-5">

            {{-- Columna izquierda: imagen --}}
            <div class="w-[50%] flex flex-col items-center gap-3">
                <span class="mt-1 text-gray-600">
                    <b>{{ $post->title }}</b>
                </span>
                <div class="w-full grid grid-cols-3 gap-3">
                    @foreach ($post->images as $image)
                        <img src="{{ asset('storage/' . $image->image) }}"
                            alt="Imagen del post"
                            class="w-[150px] h-[150px] object-cover rounded-lg mx-auto border border-[var(--negro)]"/>
                    @endforeach
                </div>
            </div>

                @if ($post->comments)
                    <span><b>Comentarios: {{ $post->comments->count() }}</b></span>
                @endif
            </div>

            {{-- Columna derecha: datos --}}
            <div class="w-[50%] flex flex-col justify-center gap-3">

                <span class="font-bold text-gray-700">Autor:</span>
                <span class="mt-1 text-gray-600">
                    {{ $post->user->username ?? 'Sin usuario' }}
                </span>

                <span class="font-bold text-gray-700">Descripción:</span>
                <span class="mt-1 text-gray-600">
                    {{ $post->description ?? 'Sin descripción' }}
                </span>

                <span class="font-bold text-gray-700">Creado:</span>
                <span class="mt-1 text-gray-600">
                    {{ $post->created_at }}
                </span>

            </div>
        </div>
    </div>
</div>
@endsection