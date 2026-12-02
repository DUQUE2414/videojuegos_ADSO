@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
@php($roles = $roles ?? ['admin', 'vendedor', 'cliente'])

<div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Usuarios</h1>
        <a
            href="{{ route('admin.users.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700"
        >
            + Nuevo usuario
        </a>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="mb-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
        <input
            name="q"
            value="{{ $q }}"
            placeholder="Nombre o email"
            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:outline-none sm:w-64"
        >
        <select
            name="role"
            class="w-full rounded-lg border border-gray-300 py-2 pl-3 pr-8 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:outline-none sm:w-44"
        >
            <option value="">Rol (todos)</option>
            @foreach($roles as $r)
                <option value="{{ $r }}" {{ $role === $r ? 'selected' : '' }}>
                    {{ ucfirst($r) }}
                </option>
            @endforeach
        </select>
        <div class="flex items-center gap-2 sm:ml-1">
            <button
                type="submit"
                class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800"
            >
                Aplicar
            </button>
            @if(request()->hasAny(['q', 'role']))
                <a
                    href="{{ route('admin.users.index') }}"
                    class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                >
                    Limpiar
                </a>
            @endif
        </div>
    </form>

    @if($users->count())
        <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Rol</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($users as $u)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $u->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $u->email }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ ucfirst($u->role) }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a
                                        href="{{ route('admin.users.edit', $u) }}"
                                        class="rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50"
                                    >
                                        Editar
                                    </a>
                                    @if(auth()->id() !== $u->id)
                                        <form
                                            method="POST"
                                            action="{{ route('admin.users.destroy', $u) }}"
                                            onsubmit="return confirm('¿Eliminar este usuario?')"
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
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex items-center justify-between">
            {{ $users->links() }}
        </div>
    @else
        <p class="rounded-xl border border-gray-200 bg-white p-6 text-sm text-gray-600">No hay usuarios.</p>
    @endif
</div>
@endsection