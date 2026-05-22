@extends('layouts.admin')

@section('title', 'Crear Oferta de Trabajo')
@section('content')
<div class="w-full h-full p-4 md:p-12">
    <div class="w-full bg-white rounded-lg shadow-sm p-4 flex flex-col justify-center items-center gap-4">
        <div class="w-full max-w-xl flex flex-col gap-4">
            <form action="{{ route('admin.work.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg text-sm">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="flex flex-col">
                    <label for="title" class="font-bold">Título:</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                        class="border rounded-lg p-2 mt-2 {{ $errors->has('title') ? 'border-red-500' : 'border-gray-500' }}"/>
                    @error('title') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col">
                    <label for="location" class="font-bold">Ubicación:</label>
                    <input type="text" name="location" value="{{ old('location') }}"
                        class="border rounded-lg p-2 mt-2 {{ $errors->has('location') ? 'border-red-500' : 'border-gray-500' }}"/>
                    @error('location') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col">
                    <label for="formation" class="font-bold">Formación requerida:</label>
                    <input type="text" name="formation" value="{{ old('formation') }}"
                        class="border rounded-lg p-2 mt-2 {{ $errors->has('formation') ? 'border-red-500' : 'border-gray-500' }}"/>
                    @error('formation') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col">
                    <label for="abilities" class="font-bold">Habilidades:</label>
                    <input type="text" name="abilities" value="{{ old('abilities') }}"
                        class="border rounded-lg p-2 mt-2 {{ $errors->has('abilities') ? 'border-red-500' : 'border-gray-500' }}"/>
                    @error('abilities') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col">
                    <label for="salary" class="font-bold">Salario (€):</label>
                    <input type="number" name="salary" value="{{ old('salary') }}" step="0.01" min="0"
                        class="border rounded-lg p-2 mt-2 {{ $errors->has('salary') ? 'border-red-500' : 'border-gray-500' }}"/>
                    @error('salary') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col">
                    <label for="description" class="font-bold">Descripción:</label>
                    <textarea name="description" rows="4"
                        class="border rounded-lg p-2 mt-2 resize-none {{ $errors->has('description') ? 'border-red-500' : 'border-gray-500' }}">{{ old('description') }}</textarea>
                    @error('description') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="px-3 py-2.5 text-[var(--negro)] bg-[var(--verde)] rounded-lg hover:bg-[var(--negro)] hover:text-[var(--beige)] transition duration-300">
                    Crear Oferta
                </button>

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

            </form>
        </div>
    </div>
</div>
@endsection