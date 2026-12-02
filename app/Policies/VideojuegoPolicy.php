<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Videojuego;

class VideojuegoPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Videojuego $videojuego): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || in_array($user->role, ['vendedor', 'moderador'], true);
    }

    public function update(User $user, Videojuego $videojuego): bool
    {
        return $user->isAdmin() || in_array($user->role, ['vendedor', 'moderador'], true);
    }

    public function delete(User $user, Videojuego $videojuego): bool
    {
        return $user->isAdmin();
    }
}