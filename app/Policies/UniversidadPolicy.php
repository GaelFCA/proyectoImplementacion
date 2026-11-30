<?php

namespace App\Policies;

use App\Models\Universidad;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class UniversidadPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->tieneRol('coordinador')) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->tieneRol(['jefe_carrera', 'alumno']);
    }

    public function view(User $user, Universidad $universidad): bool
    {
        return $user->tieneRol(['jefe_carrera', 'alumno']);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Universidad $universidad): bool
    {
        return false;
    }

    public function delete(User $user, Universidad $universidad): bool
    {
        return false;
    }

    public function restore(User $user, Universidad $universidad): bool
    {
        return false;
    }

    public function forceDelete(User $user, Universidad $universidad): bool
    {
        return false;
    }
}
