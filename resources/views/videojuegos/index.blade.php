@extends('layouts.app')

@section('title', 'Videojuegos')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Catálogo de Videojuegos</h1>
            <p class="mt-1 text-sm text-gray-500">Consulta y administra el inventario de videojuegos.</p>
        </div>

        @can('create', App\Models\Videojuego::class)
            <a
                href="{{ route('videojuegos.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700"
            >
                + Nuevo videojuego
            </a>
        @endcan
    </div>

    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('videojuegos.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <input
                type="text"
                name="q"
                value="{{ $q ?? '' }}"
                placeholder="Buscar por nombre..."
                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:max-w-xs"
            >

            <input
                type="text"
                name="plataforma"
                value="{{ $plataforma ?? '' }}"
                placeholder="Plataforma (ej. PS5, PC)"
                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:max-w-xs"
            >

            <button
                type="submit"
                class="rounded-lg bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-900"
            >
                Filtrar
            </button>

            @if (!empty($q) || !empty($plataforma))
                <a
                    href="{{ route('videojuegos.index') }}"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                >
                    Limpiar
                </a>
            @endif
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-600">
                    <tr>
                        <th class="px-4 py-3.5">Nombre</th>
                        <th class="px-4 py-3.5">Plataforma</th>
                        <th class="px-4 py-3.5">Stock</th>
                        <th class="px-4 py-3.5">Lanzamiento</th>
                        <th class="px-4 py-3.5">Precio</th>
                        <th class="px-4 py-3.5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse ($videojuegos as $videojuego)
                        <tr class="hover:bg-gray-50/80">
                            <td class="whitespace-nowrap px-4 py-3.5 font-medium text-gray-900">{{ $videojuego->nombre }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5">{{ $videojuego->plataforma }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5">{{ $videojuego->stock }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5">
                                {{ $videojuego->lanzamiento ? $videojuego->lanzamiento->format('Y-m-d') : '—' }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5">${{ number_format($videojuego->precio, 2) }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    @can('update', $videojuego)
                                        <a
                                            href="{{ route('videojuegos.edit', $videojuego) }}"
                                            class="rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50"
                                        >
                                            Editar
                                        </a>
                                    @endcan

                                    @can('delete', $videojuego)
                                        <form
                                            action="{{ route('videojuegos.destroy', $videojuego) }}"
                                            method="POST"
                                            onsubmit="return confirm('¿Eliminar este videojuego?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="rounded-md bg-red-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-red-700"
                                            >
                                                Eliminar
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">
                                No hay videojuegos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($videojuegos->hasPages())
        <div class="mt-5">
            {{ $videojuegos->links() }}
        </div>
    @endif
</div>
@endsection