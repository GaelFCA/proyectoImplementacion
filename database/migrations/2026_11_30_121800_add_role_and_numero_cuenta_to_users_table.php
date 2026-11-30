<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('alumno')->after('password');
            $table->string('numero_cuenta', 9)->nullable()->unique()->after('role');

            $table->foreign('numero_cuenta')
                ->references('numero_cuenta')
                ->on('alumnos')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['numero_cuenta']);
            $table->dropUnique(['numero_cuenta']);
            $table->dropColumn(['role', 'numero_cuenta']);
        });
    }
};
