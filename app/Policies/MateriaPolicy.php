<?php

namespace App\Policies;

use App\Models\Materia;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MateriaPolicy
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

    public function view(User $user, Materia $materia): bool
    {
        return $user->tieneRol(['jefe_carrera', 'alumno']);
    }

    public function create(User $user): bool
    {
        return $user->tieneRol(['jefe_carrera', 'alumno']);
    }

    public function update(User $user, Materia $materia): bool
    {
        return $user->tieneRol('jefe_carrera');
    }

    public function delete(User $user, Materia $materia): bool
    {
        return $user->tieneRol('jefe_carrera');
    }

    public function restore(User $user, Materia $materia): bool
    {
        return false;
    }

    public function forceDelete(User $user, Materia $materia): bool
    {
        return false;
    }
}
