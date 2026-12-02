@extends('layouts.app')

@section('title', 'Usuarios — Gestor Videojuegos')

@section('content')
@php($roles = $roles ?? ['admin', 'vendedor', 'cliente'])

<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="text-xs font-semibold uppercase tracking-widest text-violet-400">Administración</span>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-white">Usuarios del Sistema</h1>
        </div>
        <a
            href="{{ route('admin.users.create') }}"
            class="inline-flex items-center gap-2 rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-violet-600/25 transition hover:bg-violet-500"
        >
            <span>+</span>
            <span>Nuevo usuario</span>
        </a>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="mb-6 flex flex-wrap items-center gap-3 rounded-2xl border border-slate-800 bg-slate-900/80 p-4">
        <input
            name="q"
            value="{{ $q }}"
            placeholder="Buscar por nombre o email..."
            class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:border-violet-500 focus:outline-none sm:w-64"
        >
        <select
            name="role"
            class="rounded-xl border border-slate-700 bg-slate-950/80 px-3.5 py-2 text-sm text-white focus:border-violet-500 focus:outline-none"
        >
            <option value="">Todos los roles</option>
            @foreach($roles as $r)
                <option value="{{ $r }}" {{ $role === $r ? 'selected' : '' }}>
                    {{ ucfirst($r) }}
                </option>
            @endforeach
        </select>
        <button
            type="submit"
            class="rounded-xl bg-cyan-500 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-400"
        >
            Filtrar
        </button>
        @if(request()->hasAny(['q', 'role']))
            <a
                href="{{ route('admin.users.index') }}"
                class="rounded-xl border border-slate-700 bg-slate-800 px-3.5 py-2 text-sm font-medium text-slate-300 transition hover:bg-slate-700 hover:text-white"
            >
                Limpiar
            </a>
        @endif
    </form>

    @if($users->count())
        <div class="overflow-x-auto rounded-2xl border border-slate-800 bg-slate-900/90 shadow-xl">
            <table class="min-w-full divide-y divide-slate-800 text-left text-sm">
                <thead class="bg-slate-950/70 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5">Usuario</th>
                        <th class="px-5 py-3.5">Email</th>
                        <th class="px-5 py-3.5">Rol</th>
                        <th class="px-5 py-3.5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80 text-slate-200">
                    @foreach($users as $u)
                        @php
                            $badgeClass = match($u->role) {
                                'admin' => 'border-violet-500/40 bg-violet-500/15 text-violet-300',
                                'vendedor' => 'border-cyan-500/40 bg-cyan-500/15 text-cyan-300',
                                default => 'border-emerald-500/40 bg-emerald-500/15 text-emerald-300',
                            };
                        @endphp
                        <tr class="transition hover:bg-slate-800/40">
                            <td class="px-5 py-3.5 font-semibold text-white">{{ $u->name }}</td>
                            <td class="px-5 py-3.5 text-slate-400">{{ $u->email }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $badgeClass }}">
                                    {{ ucfirst($u->role) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a
                                        href="{{ route('admin.users.edit', $u) }}"
                                        class="rounded-lg border border-slate-700 bg-slate-800 px-3 py-1 text-xs font-medium text-slate-200 transition hover:border-violet-500/50 hover:text-white"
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
                                                class="rounded-lg border border-rose-500/30 bg-rose-500/15 px-3 py-1 text-xs font-medium text-rose-300 transition hover:bg-rose-600 hover:text-white"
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

        <div class="mt-5">
            {{ $users->links() }}
        </div>
    @else
        <div class="rounded-2xl border border-slate-800 bg-slate-900/80 p-8 text-center text-sm text-slate-400">
            No hay usuarios registrados con ese criterio.
        </div>
    @endif
</div>
@endsection