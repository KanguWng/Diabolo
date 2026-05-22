@extends('layouts.admin')

@section('title', 'Crear Producto')
@section('content')
<div class="w-full h-full p-4 md:p-12">
    <div class="w-full bg-white rounded-lg shadow-sm p-4 flex flex-col justify-center items-center gap-4">
        <div class="w-full max-w-xl flex flex-col gap-4">
            <form action="{{ route('admin.marketplace.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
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
                    <label for="subtitle" class="font-bold">Subtítulo:</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle') }}"
                        class="border rounded-lg p-2 mt-2 {{ $errors->has('subtitle') ? 'border-red-500' : 'border-gray-500' }}"/>
                    @error('subtitle') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col">
                    <label for="condition" class="font-bold">Condición:</label>
                    <div class="relative mt-2">
                        <select name="condition" class="w-full appearance-none border rounded-lg p-2 pr-8 {{ $errors->has('condition') ? 'border-red-500' : 'border-gray-500' }}">
                            <option value="">Selecciona una condición</option>
                            @foreach (['Nuevo', 'Como nuevo', 'Usado'] as $condition)
                                <option value="{{ $condition }}" {{ old('condition') === $condition ? 'selected' : '' }}>
                                    {{ $condition }}
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                    @error('condition') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col">
                    <label for="images" class="font-bold">Imagenes:</label>
                    <input type="file" name="images[]" accept="image/*" multiple
                        class="border rounded-lg p-2 mt-2 {{ $errors->has('images') ? 'border-red-500' : 'border-gray-500' }}"/>
                    @error('images.*') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col">
                    <label for="description" class="font-bold">Descripción:</label>
                    <textarea name="description" rows="4"
                        class="border rounded-lg p-2 mt-2 resize-none {{ $errors->has('description') ? 'border-red-500' : 'border-gray-500' }}">{{ old('description') }}</textarea>
                    @error('description') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col">
                    <label for="price" class="font-bold">Precio (€):</label>
                    <input type="number" name="price" value="{{ old('price') }}" step="0.01" min="0"
                        class="border rounded-lg p-2 mt-2 {{ $errors->has('price') ? 'border-red-500' : 'border-gray-500' }}"/>
                    @error('price') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="px-3 py-2.5 text-[var(--negro)] bg-[var(--verde)] rounded-lg hover:bg-[var(--negro)] hover:text-[var(--beige)] transition duration-300">
                    Crear Producto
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