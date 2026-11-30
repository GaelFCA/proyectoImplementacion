<?php

namespace App\Policies;

use App\Models\PlanTrabajo;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PlanTrabajoPolicy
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

    public function view(User $user, PlanTrabajo $planTrabajo): bool
    {
        return $user->tieneRol(['jefe_carrera', 'alumno']);
    }

    public function create(User $user): bool
    {
        return $user->tieneRol('jefe_carrera');
    }

    public function update(User $user, PlanTrabajo $planTrabajo): bool
    {
        return $user->tieneRol('jefe_carrera');
    }

    public function delete(User $user, PlanTrabajo $planTrabajo): bool
    {
        return false;
    }

    public function restore(User $user, PlanTrabajo $planTrabajo): bool
    {
        return false;
    }

    public function forceDelete(User $user, PlanTrabajo $planTrabajo): bool
    {
        return false;
    }
}
