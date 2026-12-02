<?php

namespace App\Http\Controllers;

use App\Models\Videojuego;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VideojuegoController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Videojuego::class);

        $q = trim((string) $request->get('q', ''));
        $plataforma = trim((string) $request->get('plataforma', ''));

        $videojuegos = Videojuego::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('nombre', 'like', "%{$q}%");
            })
            ->when($plataforma !== '', function ($query) use ($plataforma) {
                $query->where('plataforma', $plataforma);
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('videojuegos.index', compact('videojuegos', 'q', 'plataforma'));
    }

    public function create(): View
    {
        $this->authorize('create', Videojuego::class);

        return view('videojuegos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Videojuego::class);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'plataforma' => ['required', 'string', 'max:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'lanzamiento' => ['nullable', 'date'],
            'precio' => ['required', 'numeric', 'min:0'],
        ]);

        Videojuego::create($validated);

        return redirect()
            ->route('videojuegos.index')
            ->with('ok', 'Videojuego registrado correctamente.');
    }

    public function edit(Videojuego $videojuego): View
    {
        $this->authorize('update', $videojuego);

        return view('videojuegos.edit', compact('videojuego'));
    }

    public function update(Request $request, Videojuego $videojuego): RedirectResponse
    {
        $this->authorize('update', $videojuego);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'plataforma' => ['required', 'string', 'max:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'lanzamiento' => ['nullable', 'date'],
            'precio' => ['required', 'numeric', 'min:0'],
        ]);

        $videojuego->update($validated);

        return redirect()
            ->route('videojuegos.index')
            ->with('ok', 'Videojuego actualizado correctamente.');
    }

    public function destroy(Videojuego $videojuego): RedirectResponse
    {
        $this->authorize('delete', $videojuego);

        $videojuego->delete();

        return redirect()
            ->route('videojuegos.index')
            ->with('ok', 'Videojuego eliminado correctamente.');
    }
}