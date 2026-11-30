<?php

namespace App\Policies;

use App\Models\Condicion;
use App\Models\User;

class CondicionPolicy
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

    public function view(User $user, Condicion $condicion): bool
    {
        return $user->tieneRol(['jefe_carrera', 'alumno']);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Condicion $condicion): bool
    {
        return false;
    }

    public function delete(User $user, Condicion $condicion): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    public function restore(User $user, Condicion $condicion): bool
    {
        return false;
    }

    public function restoreAny(User $user): bool
    {
        return false;
    }

    public function forceDelete(User $user, Condicion $condicion): bool
    {
        return false;
    }

    public function forceDeleteAny(User $user): bool
    {
        return false;
    }
}
