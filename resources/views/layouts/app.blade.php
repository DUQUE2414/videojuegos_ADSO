<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Videojuegos ADSO')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 font-sans text-gray-800 antialiased">
    <nav class="sticky top-0 z-20 border-b border-gray-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6">
                <a
                    href="{{ route('videojuegos.index') }}"
                    class="flex items-center gap-2 text-base font-bold tracking-tight text-gray-900"
                >
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-xs font-bold text-white shadow-sm">
                        VA
                    </span>
                    <span>Videojuegos ADSO</span>
                </a>

                @auth
                    <a
                        href="{{ route('videojuegos.index') }}"
                        class="{{ request()->routeIs('videojuegos.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }} rounded-lg px-3 py-1.5 text-sm font-medium transition"
                    >
                        Videojuegos 
                    </a>

                    @can('manage-users')
                        <a
                            href="{{ route('admin.users.index') }}"
                            class="{{ request()->routeIs('admin.users.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }} rounded-lg px-3 py-1.5 text-sm font-medium transition"
                        >
                            Usuarios
                        </a>
                    @endcan
                @endauth
            </div>

            <div class="flex flex-wrap items-center gap-3">
                @auth
                    <span class="text-sm text-gray-600">
                        Bienvenido, <strong class="font-semibold text-gray-900">{{ auth()->user()->name }}</strong>
                    </span>

                    @if (Route::has('profile.edit'))
                        <a
                            href="{{ route('profile.edit') }}"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 shadow-sm transition hover:bg-gray-50"
                        >
                            Perfil
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button
                            type="submit"
                            class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 transition hover:bg-red-100"
                        >
                            Salir
                        </button>
                    </form>
                @endauth

                @guest
                    <a
                        href="{{ route('login') }}"
                        class="rounded-lg px-3.5 py-1.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100 hover:text-gray-900"
                    >
                        Iniciar sesión
                    </a>
                    <a
                        href="{{ route('register') }}"
                        class="rounded-lg bg-indigo-600 px-4 py-1.5 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700"
                    >
                        Registrarse
                    </a>
                @endguest
            </div>
        </div>
    </nav>

    <div class="mx-auto max-w-6xl px-4 pt-4 sm:px-6 lg:px-8">
        @if (session('ok'))
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('ok') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                {{ session('error') }}
            </div>
        @endif
    </div>

    @isset($header)
        <header class="mx-auto max-w-6xl px-4 py-2 sm:px-6 lg:px-8">
            {{ $header }}
        </header>
    @endisset

    <main>
        @isset($slot)
            {{ $slot }}
        @else
            @yield('content')
        @endisset
    </main>
</body>
</html>