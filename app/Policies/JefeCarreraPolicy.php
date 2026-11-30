<?php

namespace App\Policies;

use App\Models\JefeCarrera;
use App\Models\User;

class JefeCarreraPolicy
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

    public function view(User $user, JefeCarrera $jefeCarrera): bool
    {
        return $user->tieneRol(['jefe_carrera', 'alumno']);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, JefeCarrera $jefeCarrera): bool
    {
        return false;
    }

    public function delete(User $user, JefeCarrera $jefeCarrera): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    public function restore(User $user, JefeCarrera $jefeCarrera): bool
    {
        return false;
    }

    public function restoreAny(User $user): bool
    {
        return false;
    }

    public function forceDelete(User $user, JefeCarrera $jefeCarrera): bool
    {
        return false;
    }

    public function forceDeleteAny(User $user): bool
    {
        return false;
    }
}
