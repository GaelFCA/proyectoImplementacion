<?php

namespace App\Helpers;

class UserHelper
{
    /**
     * Roles disponibles para los usuarios del sistema.
     */
    public static function roles(): array
    {
        return [
            'coordinador' => 'Coordinador',
            'jefe_carrera' => 'Jefe de carrera',
            'alumno' => 'Alumno',
        ];
    }
}
