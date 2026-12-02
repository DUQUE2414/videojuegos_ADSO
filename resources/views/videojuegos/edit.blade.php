@extends('layouts.app')

@section('title', 'Editar videojuego')

@section('content')
<div class="mx-auto max-w-2xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Editar videojuego</h1>
        <p class="mt-1 text-sm text-gray-500">Actualiza la información del videojuego seleccionado.</p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('videojuegos.update', $videojuego) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre', $videojuego->nombre) }}" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm">
                @error('nombre') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Plataforma</label>
                <input type="text" name="plataforma" value="{{ old('plataforma', $videojuego->plataforma) }}" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm">
                @error('plataforma') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Stock</label>
                    <input type="number" name="stock" min="0" value="{{ old('stock', $videojuego->stock) }}" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm">
                    @error('stock') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Lanzamiento</label>
                    <input type="date" name="lanzamiento" value="{{ old('lanzamiento', optional($videojuego->lanzamiento)->format('Y-m-d')) }}" class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm">
                    @error('lanzamiento') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Precio</label>
                    <input type="number" name="precio" step="0.01" min="0" value="{{ old('precio', $videojuego->precio) }}" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm">
                    @error('precio') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('videojuegos.index') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Cancelar
                </a>
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                    Actualizar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection