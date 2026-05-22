@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
<div class="w-full h-screen">
  <div class="fade-up w-full rounded-lg bg-white shadow-lg p-4">
    <h1 class="text-lg text-[var(--negro)] font-bold mb-3">Comentarios</h1>
    <div class="w-full">
      <div class="flex justify-between items-center my-4">
        <form action="{{ route('admin.comments.index') }}" method="GET" class="w-full flex gap-3 relative">   
          <input
            type="search"
            name="search"
            class="block w-[250px] px-3 py-2.5 border border-default-medium text-sm rounded-lg shadow-xs"
            placeholder="Search"
            value="{{ request('search') }}"
          />
          <button type="submit" class="px-3 py-2.5 !rounded-lg text-black bg-[var(--verde)] hover:bg-[var(--negro)] hover:!text-[var(--beige)] transition duration-300">Search</button>
        </form>
      </div>

      @php
        $field = request('field', 'created_at');
        $direction = request('direction', 'desc');
        $nextDirection = $direction === 'asc' ? 'desc' : 'asc';
        $search = request('search');
      @endphp

      {{-- Cabeceras --}}
      <div class="grid grid-cols-5 py-3 border-b border-gray-300">
        <div class="item-form flex items-center text-center gap-1">
          ID
          <a href="{{ route('admin.comments.index', ['field' => 'id', 'direction' => $nextDirection, 'search' => $search]) }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" 
              class="size-4 cursor-pointer rotate-90 {{ $field === 'id' ? 'text-blue-600' : 'text-gray-400' }} hover:text-blue-600">
              <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
            </svg>
          </a>
        </div>
        <div class="item-form flex items-center text-center gap-1">
          Username
          <a href="{{ route('admin.comments.index', ['field' => 'username', 'direction' => $nextDirection, 'search' => $search]) }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" 
              class="size-4 cursor-pointer rotate-90 {{ $field === 'username' ? 'text-blue-600' : 'text-gray-400' }} hover:text-blue-600">
              <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
            </svg>
          </a>
        </div>
        <div class="item-form text-center">Comentario</div>
        <div class="item-form flex items-center gap-1">
          Fecha
          <a href="{{ route('admin.comments.index', ['field' => 'created_at', 'direction' => $nextDirection, 'search' => $search]) }}">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" 
                  class="size-4 cursor-pointer rotate-90 {{ $field === 'created_at' ? 'text-blue-600' : 'text-gray-400' }}">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
              </svg>
          </a>
        </div>
        <div class="item-form text-center">Acciones</div>
      </div>

      {{-- Filas --}}
      @foreach($comments as $comment)
      <div class="grid grid-cols-1 md:grid-cols-5 py-3 border border-gray-300">
        <div class="item-form border-r border-gray-300">{{ $comment->id }}</div>
        <div class="item-form border-r border-gray-300">
          @if($comment->user)
          <a href="{{ route('admin.users.show', $comment->user->id )}}" class="text-black">
            {{ $comment->user->username ?? 'Sin usuario' }}
          </a>
          @endif
        </div>
        <div class="item-form border-r border-gray-300">{{ $comment->content }}</div>
        <div class="item-form text-sm text-gray-500">
            {{ $comment->created_at->format('d/m/Y') }}
            <span class="text-xs block text-gray-400">{{ $comment->created_at->format('H:i') }} hs</span>
        </div>
        <div class="item-form flex gap-3 justify-center">
          <a href="{{ route('admin.comments.show', $comment)}}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-blue-700 cursor-pointer hover:text-[var(--negro)]">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            </svg>
          </a>
          <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar este comentario?')">
            @csrf
            @method('DELETE')
            <button type="submit">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-red-700 cursor-pointer hover:text-[var(--negro)]">
                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
              </svg>
            </button>
          </form>
        </div>
      </div>
      @endforeach

      {{-- Paginación --}}
      <div class="mt-4">
        {{ $comments->appends(request()->query())->links() }}
      </div>

    </div>
  </div>
</div>
@endsection