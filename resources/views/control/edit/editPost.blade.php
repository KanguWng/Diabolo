@extends('layouts.admin')

@section('title', 'Editar Post')
@section('content')
<div class="w-full p-4 md:p-12">
    <div class="w-full bg-white rounded-lg shadow-sm p-4 flex flex-col justify-center items-center gap-4">

        <div class="w-full h-full flex justify-center items-center text-center gap-4">
            <div class="flex flex-col gap-3">
                <h1 class="text-xl font-bold">{{ $post->title }}</h1>
                <div class="grid grid-cols-3 gap-3">
                    @foreach ($post->images as $image)
                        <img src="{{ asset('storage/' . $image->image) }}"
                            alt="Imagen del post"
                            class="w-[100px] h-[100px] object-cover rounded-lg mx-auto border border-[var(--negro)]"/>
                        
                            <form action="{{ route('admin.destroy.image.post', $image->id) }}" method="POST" class="inline-flex">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-2.5 text-[var(--negro)] bg-[var(--rojo)] rounded-lg hover:bg-[var(--negro)] hover:text-[var(--beige)] transition duration-300">
                                    Eliminar Imagen
                                </button>
                            </form>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="w-full max-w-xl flex flex-col gap-4">
            <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
                @csrf
                @method('PUT')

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
                    <input type="text" name="title" value="{{ old('title', $post->title) }}"
                        class="border rounded-lg p-2 mt-2 {{ $errors->has('title') ? 'border-red-500' : 'border-gray-500' }}"/>
                    @error('title') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col">
                    <label for="description" class="font-bold">Descripción:</label>
                    <textarea name="description" rows="4"
                        class="border rounded-lg p-2 mt-2 resize-none {{ $errors->has('description') ? 'border-red-500' : 'border-gray-500' }}">{{ old('description', $post->description) }}</textarea>
                    @error('description') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col">
                    <label for="images" class="font-bold">Imagenes:</label>
                    <input type="file" name="images[]" accept="image/*" multiple
                        class="border rounded-lg p-2 mt-2 {{ $errors->has('images') ? 'border-red-500' : 'border-gray-500' }}"/>
                    @error('images') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="px-3 py-2.5 text-[var(--negro)] bg-[var(--verde)] rounded-lg hover:bg-[var(--negro)] hover:text-[var(--beige)] transition duration-300">
                    Actualizar Post
                </button>

                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

            </form>
        </div>
    </div>
</div>
@endsection