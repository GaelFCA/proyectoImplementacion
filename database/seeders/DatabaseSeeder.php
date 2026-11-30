<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Universidad;
use App\Models\Alumno;
use App\Models\Carrera;
use App\Models\Condicion;
use App\Models\JefeCarrera;
use App\Models\Materia;
use App\Models\PlanTrabajo;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UniversidadSeeder::class,
            PlanTrabajoSeeder::class,
            CondicionSeeder::class,
            CoordinadorSeeder::class,
            CarreraSeeder::class,
            JefeCarreraSeeder::class,
            MateriaSeeder::class,
            AlumnoSeeder::class,
        ]);

        User::factory()->create([
            'name' => 'Coordinador',
            'email' => 'coordinador@filament.com',
            'password' => '1',
            'role' => 'coordinador',
        ]);

        User::factory()->create([
            'name' => 'Jefe de Carrera',
            'email' => 'jefecarrera@filament.com',
            'password' => '1',
            'role' => 'jefe_carrera',
        ]);

        User::factory()->create([
            'name' => 'Alumno',
            'email' => 'alumno@filament.com',
            'password' => '1',
            'role' => 'alumno',
            'numero_cuenta' => Alumno::query()->value('numero_cuenta'),
        ]);
    }
}
