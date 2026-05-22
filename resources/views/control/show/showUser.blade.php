@extends('layouts.admin')

@section('title', 'Detalles de Usuario')

@section('content')
<div class="w-full h-full p-4 md:p-12">
    <div class="w-full bg-white rounded-lg shadow-sm p-6 flex justify-center">
            
        <div class="w-full flex justify-between gap-5">
            <div class="w-[50%] flex flex-col items-center gap-3">
                <span class="mt-1 text-gray-600">
                    <b>{{ $user->name }}</b>
                </span>
                <img src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : asset('storage/default.png') }}" alt="Foto de Perfil del Usuario" class="w-[150px] h-[150px] object-cover rounded-full mx-auto border border-[var(--negro)]"/>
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
            
            <div class="w-[50%] flex flex-col justify-center gap-3">
                <span class="font-bold text-gray-700">Usuario:</span>
                <span class="mt-1 text-gray-600">
                    {{ $user->username }}
                </span>
                <span class="font-bold text-gray-700">Email:</span>
                <span class="mt-1 text-gray-600">
                    {{ $user->email }}
                </span>
                <span class="font-bold text-gray-700">Teléfono:</span>
                <span class="mt-1 text-gray-600">
                    {{ $user->phone }}
                </span>
                <span class="font-bold text-gray-700">Descripción:</span>
                <span class="mt-1 text-gray-600">
                    {{ $user->description ?? 'Sin descripción' }}
                </span>
                <span class="font-bold text-gray-700">Rol:</span>
                <span class="mt-1 text-gray-600">
                    {{ ucfirst($user->role) }}
                </span>
                <span class="font-bold text-gray-700">Creado:</span>
                <span class="mt-1 text-gray-600">
                    {{ $user->created_at }}
                </span>
            </div>
        </div>
    </div>
</div>
@endsection