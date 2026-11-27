<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecutar la migración
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Relación con la tabla roles
            $table->foreignId('role_id')
                ->after('id')
                ->constrained('roles')
                ->restrictOnDelete();

            // Estado del usuario: activo o inactivo
            $table->boolean('activo')
                ->default(true)
                ->after('password');

            // Fecha y hora del último inicio de sesión
            $table->timestamp('ultimo_acceso')
                ->nullable()
                ->after('activo');
        });
    }

    /**
     * Revertir los cambios de la migración
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Eliminar relación y columna role_id
            $table->dropConstrainedForeignId('role_id');

            // Eliminar columnas adicionales
            $table->dropColumn([
                'activo',
                'ultimo_acceso',
            ]);
        });
    }
};