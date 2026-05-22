@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
<div class="w-full">
    <div class="w-full h-full p-4 bg-white rounded-lg shadow-md bg-white">
        <h1 class="!text-xl !font-bold mb-3">Gestión de Posts</h1>
        <div class="w-full">
          <div class="w-full flex justify-between items-center mb-3">
              <form action="{{ route('admin.posts.index') }}" method="GET" class="w-full flex gap-3 relative">   
                  <input
                      type="search"
                      name="search"
                      class="block w-[250px] px-3 py-2.5 border border-default-medium text-sm rounded-lg shadow-xs"
                      placeholder="Search"
                      value="{{ request('search') }}"
                  />
                  <button type="submit" class="px-3 py-2.5 !rounded-lg text-black bg-[var(--verde)] hover:bg-[var(--negro)] hover:!text-[var(--beige)] transition duration-300">Search</button>
              </form>
              
              <a href="{{ route('admin.posts.create') }}" 
                class="flex items-center gap-1.5 px-3 py-2.5 rounded-lg bg-[var(--verde)] hover:bg-black hover:text-[var(--beige)] text-black text-sm transition duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 hover:text-[var(--beige)]">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 16.875h3.375m0 0h3.375m-3.375 0V13.5m0 3.375v3.375M6 10.5h2.25a2.25 2.25 0 0 0 2.25-2.25V6a2.25 2.25 0 0 0-2.25-2.25H6A2.25 2.25 0 0 0 3.75 6v2.25A2.25 2.25 0 0 0 6 10.5Zm0 9.75h2.25A2.25 2.25 0 0 0 10.5 18v-2.25a2.25 2.25 0 0 0-2.25-2.25H6a2.25 2.25 0 0 0-2.25 2.25V18A2.25 2.25 0 0 0 6 20.25Zm9.75-9.75H18a2.25 2.25 0 0 0 2.25-2.25V6A2.25 2.25 0 0 0 18 3.75h-2.25A2.25 2.25 0 0 0 13.5 6v2.25a2.25 2.25 0 0 0 2.25 2.25Z" />
              </svg>
              </a>
              </div>
              @php
                  $field = request('field', 'id');
                  $direction = request('direction', 'desc');
                  $nextDirection = $direction === 'asc' ? 'desc' : 'asc';
                  $search = request('search');
              @endphp
  
              <div class="grid grid-cols-1 md:grid-cols-4 py-3  border-b border-gray-300">
                  <div class="item-form flex items-center text-center gap-1">
                      ID
                      <a href="{{ route('admin.posts.index', ['field' => 'id', 'direction' => $nextDirection, 'search' => $search]) }}">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" 
                              class="size-4 cursor-pointer rotate-90 {{ $field === 'id' ? 'text-blue-600' : 'text-gray-400' }} hover:text-blue-600">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                          </svg>
                      </a>
                  </div>
                  <div class="item-form flex items-center text-center gap-1">
                      Title
                      <a href="{{ route('admin.posts.index', ['field' => 'title', 'direction' => $nextDirection, 'search' => $search]) }}">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" 
                              class="size-4 cursor-pointer rotate-90 {{ $field === 'title' ? 'text-blue-600' : 'text-gray-400' }} hover:text-blue-600">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                          </svg>
                      </a>
                  </div>
                  <div class="item-form flex items-center text-center gap-1">
                      Descripción
                      <a href="{{ route('admin.posts.index', ['field' => 'description', 'direction' => $nextDirection, 'search' => $search]) }}">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" 
                              class="size-4 cursor-pointer rotate-90 {{ $field === 'description' ? 'text-blue-600' : 'text-gray-400' }} hover:text-blue-600">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                          </svg>
                      </a>
                  </div>
                <div class="item-form text-center">Acciones</div>

              </div>
          
          
              @foreach ($posts as $post)
              <div class="grid grid-cols-1 md:grid-cols-4 py-3 border border-gray-300">
                  <div class="item-form border-r border-gray-300">{{ $post->id}}</div>
                  <div class="item-form border-r border-gray-300">
                    <a href="{{ route('admin.posts.show', $post->id )}}" class="text-black hover:text-blue-500">
                      {{ $post->title }}
                    </a>
                  </div>
                  <div class="item-form border-r border-gray-300">{{ $post->description }}</div>
                  <div class="item-form flex gap-3 justify-center">
                      <a href="{{ route('admin.posts.edit', $post) }}">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-green-700 hover:text-[var(--negro)] cursor-pointer">
                          <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                          </svg>
                      </a>
                      <a href="{{ route('admin.posts.show', $post) }}">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-blue-700 hover:text-[var(--negro)] cursor-pointer">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                          </svg>
                      </a>
                      <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar este post?')">
                          @csrf
                          @method('DELETE')
                          <button type="submit">
                              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-red-700 hover:text-[var(--negro)] cursor-pointer">
                              <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                              </svg>
                          </button> 
                      </form>
                  </div>
              </div>
              @endforeach
              <div class="mt-4">
                  {{ $posts->appends(request()->query())->links() }}
              </div>
          
        </div>
    </div>
</div>
@endsection