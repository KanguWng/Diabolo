@extends('layouts.admin')

@section('title', 'User Management')
@section('content')
<div class="w-full h-full p-4 md:p-12">
    <div class="w-full bg-white rounded-lg shadow-sm p-4 flex flex-col justify-center items-center gap-4">
        <div class="w-full flex justify-center items-center text-center gap-4">
            <div class="flex flex-col gap-3">
                <h1 class="text-xl font-bold">{{ $user->username }}</h1>
                <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Foto de Perfil del Usuario" class="w-[100px] h-[100px] object-cover rounded-full mx-auto border border-[var(--negro)]"/>
            </div>
        </div>
        <div class="w-full max-w-xl flex flex-col gap-4">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
                @csrf
                @method('PUT')

                {{-- Errores generales --}}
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
                    <label for="name" class="font-bold">Nombre:</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                        class="border rounded-lg p-2 mt-2 {{ $errors->has('name') ? 'border-red-500' : 'border-gray-500' }}"/>
                    @error('name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col">
                    <label for="username" class="font-bold">Usuario:</label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" 
                        class="border rounded-lg p-2 mt-2 {{ $errors->has('username') ? 'border-red-500' : 'border-gray-500' }}"/>
                    @error('username') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col">
                    <label for="email" class="font-bold">Email:</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                        class="border rounded-lg p-2 mt-2 {{ $errors->has('email') ? 'border-red-500' : 'border-gray-500' }}"/>
                    @error('email') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col">
                    <label for="phone" class="font-bold">Teléfono:</label>
                    <input type="number" name="phone" value="{{ old('phone', $user->phone) }}" 
                        class="border rounded-lg p-2 mt-2 {{ $errors->has('phone') ? 'border-red-500' : 'border-gray-500' }}"/>
                    @error('phone') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col">
                    <label for="description" class="font-bold">Descripción:</label>
                    <textarea type="text" name="description" 
                        class="border rounded-lg p-2 mt-2 {{ $errors->has('description') ? 'border-red-500' : 'border-gray-500' }}">{{ old('description', $user->description) }}</textarea>
                    @error('description') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col">
                    <label for="role" class="font-bold">Rol:</label>
                    <select name="role" class="border rounded-lg p-2 mt-2 {{ $errors->has('role') ? 'border-red-500' : 'border-gray-500' }}">
                        @foreach (['admin', 'worker', 'business'] as $role)
                            <option value="{{ $role }}" {{ old('role', $user->role) === $role ? 'selected' : '' }}>
                                {{ ucfirst($role) }}
                            </option>
                        @endforeach
                    </select>
                    @error('role') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col">
                    <label for="profile_photo" class="font-bold">Foto de perfil:</label>
                    <input type="file" name="profile_photo" 
                        class="border rounded-lg p-2 mt-2 {{ $errors->has('profile_photo') ? 'border-red-500' : 'border-gray-500' }}"/>
                    @error('profile_photo') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="px-3 py-2.5 text-[var(--negro)] bg-[var(--verde)] rounded-lg hover:bg-[var(--negro)] hover:text-[var(--beige)] transition duration-300">Actualizar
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