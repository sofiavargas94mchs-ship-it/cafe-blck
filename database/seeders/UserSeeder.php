<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $rolAdmin = Role::where('nombre', 'administrador')->firstOrFail();

        User::updateOrCreate(
            ['email' => 'admin@blckco.test'],   // Se busca por correo
            [
                'name'     => 'Administrador BLCK',
                'password' => 'Cambiar_2026*',   // El modelo la cifra sola (cast hashed)
                'role_id'  => $rolAdmin->id,
                'activo'   => true,
            ]
        );
    }
}