<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear el rol Admin (si no existe)
        $roleId = DB::table('moonshine_user_roles')->firstOrCreate(
            ['name' => 'Admin'],
            ['created_at' => now(), 'updated_at' => now()]
        )->id;

        // 2. Crear el usuario admin
        DB::table('moonshine_users')->updateOrInsert(
            ['id' => 1],
            [
                'moonshine_user_role_id' => $roleId,
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('password123'),
                'avatar' => null,
                'remember_token' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
