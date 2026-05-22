@extends('layouts.admin')

@section('title', 'Detalles de Oferta de Trabajo')

@section('content')
<div class="w-full h-full p-4 md:p-12">
    <div class="w-full bg-white rounded-lg shadow-sm p-6 flex justify-center">

        <div class="w-full flex justify-between gap-5">

            {{-- Columna izquierda --}}
            <div class="w-[50%] flex flex-col items-center gap-3">
                <span class="mt-1 text-gray-600">
                    <b>{{ $job->title }}</b>
                </span>
                <span class="text-gray-500">{{ $job->location }}</span>

                @if ($job->inscriptions)
                    <span><b>Inscripciones: {{ $job->inscriptions->count() }}</b></span>
                    <span><b>Usuarios Inscritos:  {{ $job->inscriptions->map(fn($i) => $i->user->name)->join(', ') }}</b></span>
                @endif
            </div>

            {{-- Columna derecha --}}
            <div class="w-[50%] flex flex-col justify-center gap-3">

                <span class="font-bold text-gray-700">Formación requerida:</span>
                <span class="mt-1 text-gray-600">
                    {{ $job->formation ?? 'No especificada' }}
                </span>

                <span class="font-bold text-gray-700">Habilidades:</span>
                <span class="mt-1 text-gray-600">
                    {{ $job->abilities ?? 'No especificadas' }}
                </span>

                <span class="font-bold text-gray-700">Salario:</span>
                <span class="mt-1 text-gray-600">
                    {{ $job->salary }}€
                </span>

                <span class="font-bold text-gray-700">Descripción:</span>
                <span class="mt-1 text-gray-600">
                    {{ $job->description ?? 'Sin descripción' }}
                </span>

                <span class="font-bold text-gray-700">Creado:</span>
                <span class="mt-1 text-gray-600">
                    {{ $job->created_at }}
                </span>

            </div>
        </div>
    </div>
</div>
@endsection