@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
<div class="w-full h-full p-4 rounded-lg shadow-md bg-white">
    <div class="p-6 space-y-6">

  <!-- Stats -->
  <div class="grid grid-cols-4 gap-3">
    <div class="bg-gray-50 rounded-lg p-4 border border-gray-100">
      <p class="text-xs text-gray-500 mb-1 font-semibold uppercase tracking-wider">Total productos</p>
      <p class="text-2xl font-medium text-blue-600">{{ $stats['total'] }}</p>
    </div>

    <div class="bg-gray-50 rounded-lg p-4 border border-gray-100">
      <p class="text-xs text-gray-500 mb-1 font-semibold uppercase tracking-wider">Valor total</p>
      <p class="text-2xl font-medium text-green-600">€{{ number_format($stats['valor_total'], 2, ',', '.') }}</p>
    </div>

    <div class="bg-gray-50 rounded-lg p-4 border border-gray-100">
      <p class="text-xs text-gray-500 mb-1 font-semibold uppercase tracking-wider">Nuevos</p>
      <p class="text-2xl font-medium text-orange-500">{{ $stats['nuevos'] }}</p>
    </div>

    <div class="bg-gray-50 rounded-lg p-4 border border-gray-100">
      <p class="text-xs text-gray-500 mb-1 font-semibold uppercase tracking-wider">Precio medio</p>
      <p class="text-2xl font-medium text-[var(--negro)]">
        €{{ $stats['total'] > 0 ? number_format($stats['valor_total'] / $stats['total'], 2, ',', '.') : '0' }}
      </p>
    </div>
  </div>

  <!-- Filtros -->
  <div class="flex flex-wrap items-center gap-3">
    <div class="relative flex-1 min-w-[180px]">
      <form method="GET" class="flex flex-wrap items-center gap-3">
        <input type="search"
              name="search"
              value="{{ request('search')}}"
              placeholder="Buscar producto..."
        />
        <select name="condition">
          <option value="">Todos los estados</option>
          <option value="Nuevo" {{ request('condition') == 'Nuevo' ? 'selected' : '' }}>Nuevo</option>
          <option value="Como nuevo" {{ request('condition') == 'Como nuevo' ? 'selected' : '' }}>Como nuevo</option>
          <option value="Usado" {{ request('condition') == 'Usado' ? 'selected' : '' }}>Usado</option>
        </select>
        <select name="order">
          <option value="">Ordenar por</option>
          <option value="price_asc" {{ request('order') == 'price_asc' ? 'selected' : '' }}>Precio: menor a mayor</option>
          <option value="price_desc" {{ request('order') == 'price_desc' ? 'selected' : '' }}>Precio: mayor a menor</option>
        </select>
        <button type="submit">Filtrar</button>
      </form>
    </div>
    <a href="{{ route('admin.marketplace.create') }}" class="flex items-center gap-1.5 px-3 py-2.5 rounded-lg bg-[var(--verde)] hover:bg-black hover:text-[var(--beige)] text-black text-sm transition duration-300">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 hover:text-[var(--beige)]">
      <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
    </svg>
    </a>
  </div>

  <!-- Tabla -->
  <div class="bg-white border border-gray-100 rounded-xl overflow-hidden">
    <table class="w-full text-sm">
      <thead class="bg-gray-50 text-gray-500 font-medium">
        <tr>
          <th class="text-left px-4 py-3">Producto</th>
          <th class="text-left px-4 py-3">Descripción</th>
          <th class="text-center px-4 py-3">Precio</th>
          <th class="text-center px-4 py-3">Stock</th>
          <th class="text-center px-4 py-3">Acciones</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">

        <!-- Fila -->
        @foreach($products as $product)
        <tr class="hover:bg-gray-50 transition-colors">
          <td class="px-4 py-3">
            <p class="font-medium text-gray-900">{{ $product->title }}</p>
            <p class="text-xs text-gray-400">{{ $product->subtitle}}</p>
          </td>
          <td class="px-4 py-3 text-gray-500">{{ $product->description}}</td>
          <td class="px-4 py-3 text-right font-medium">{{ $product->price }}€</td>
          <td class="px-4 py-3 text-center">
            <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-green-50 text-green-700">{{ $product->condition }}</span>
          </td>
          <td class="px-4 py-3 text-center align-middle">
            <div class="flex justify-center items-center gap-3">

              <a href="{{ route('admin.marketplace.edit', $product) }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-green-700 hover:text-[var(--negro)] cursor-pointer">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </a>
                <a href="{{ route('admin.marketplace.show', $product) }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-blue-700 hover:text-[var(--negro)] cursor-pointer">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </a>
                <form action="{{ route('admin.marketplace.destroy', $product) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar este producto?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-red-700 hover:text-[var(--negro)] cursor-pointer">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                    </button> 
                </form>
            </div>
          </td>
        </tr>
        @endforeach

      </tbody>
    </table>
  </div>

  <!-- Paginación -->
  <div class="mt-4">
      {{ $products->appends(request()->query())->links() }}
  </div>

</div>
</div>
@endsection