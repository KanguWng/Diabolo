@extends('layouts.admin')

@section('title', 'Detalles de Comentario')

@section('content')
<div class="w-full h-full p-4 md:p-12">
    <div class="w-full bg-white rounded-lg shadow-sm p-6 flex justify-center">

        <div class="w-full flex justify-between gap-5">

            {{-- Columna izquierda: usuario --}}
            <div class="w-[50%] flex flex-col items-center gap-3">
                <span class="mt-1 text-gray-600">
                    <b>{{ $comment->user->username ?? 'Sin usuario' }}</b>
                </span>
                <img src="{{ $comment->user->profile_photo ? asset('storage/' . $comment->user->profile_photo) : asset('storage/default.png') }}"
                    alt="Foto de perfil"
                    class="w-[150px] h-[150px] object-cover rounded-full mx-auto border border-[var(--negro)]"/>
            </div>

            {{-- Columna derecha: datos --}}
            <div class="w-[50%] flex flex-col justify-center gap-3">

                <span class="font-bold text-gray-700">Comentario:</span>
                <span class="mt-1 text-gray-600">
                    {{ $comment->content }}
                </span>

                <span class="font-bold text-gray-700">Post:</span>
                <span class="mt-1 text-gray-600">
                    {{ $comment->post->title ?? 'Sin post' }}
                </span>

                <span class="font-bold text-gray-700">ID Post:</span>
                <span class="mt-1 text-gray-600">
                    {{ $comment->post->id ?? '-' }}
                </span>

                <span class="font-bold text-gray-700">Creado:</span>
                <span class="mt-1 text-gray-600">
                    {{ $comment->created_at }}
                </span>

            </div>

        </div>
    </div>
</div>
@endsection