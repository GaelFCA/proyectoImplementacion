<?php

namespace App\Policies;

use App\Models\Materia;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MateriaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->rol, ['jefe_carrera', 'alumno', 'coordinador']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Materia $materia): bool
    {
        return in_array($user->rol, ['jefe_carrera', 'alumno', 'coordinador']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array($user->rol, ['jefe_carrera', 'alumno', 'coordinador']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Materia $materia): bool
    {
        return in_array($user->rol, ['jefe_carrera', 'coordinador']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Materia $materia): bool
    {
        return in_array($user->rol, ['jefe_carrera', 'coordinador']);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Materia $materia): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Materia $materia): bool
    {
        return false;
    }
}
