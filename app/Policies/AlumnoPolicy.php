<?php

namespace App\Policies;

use App\Models\Alumno;
use App\Models\User;

class AlumnoPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->tieneRol(['coordinador', 'jefe_carrera'])) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->tieneRol('alumno');
    }

    public function view(User $user, Alumno $alumno): bool
    {
        return $user->tieneRol('alumno') && $alumno->numero_cuenta === $user->numero_cuenta;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Alumno $alumno): bool
    {
        return $user->tieneRol('alumno') && $alumno->numero_cuenta === $user->numero_cuenta;
    }

    public function delete(User $user, Alumno $alumno): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    public function restore(User $user, Alumno $alumno): bool
    {
        return false;
    }

    public function restoreAny(User $user): bool
    {
        return false;
    }

    public function forceDelete(User $user, Alumno $alumno): bool
    {
        return false;
    }

    public function forceDeleteAny(User $user): bool
    {
        return false;
    }
}
