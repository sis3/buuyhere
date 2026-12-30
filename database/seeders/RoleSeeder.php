<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

/**
 * Rôles et premier compte administrateur buyhere.
 * Email et mot de passe : ADMIN_EMAIL et ADMIN_PASSWORD dans le .env
 * (par défaut admin@buyhere.local / password : à changer tout de suite en production).
 * Peut être relancé sans créer de doublon.
 */
class RoleSeeder extends Seeder
{
    public function run()
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'moderator', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        $admin = User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@buyhere.local')],
            ['name' => env('ADMIN_NAME', 'Administrateur buyhere'), 'password' => bcrypt(env('ADMIN_PASSWORD', 'password'))]
        );

        // L'accès à l'admin demande un email vérifié
        if (! $admin->email_verified_at) {
            $admin->forceFill(['email_verified_at' => now()])->save();
        }

        if (! $admin->hasRole('admin')) {
            $admin->assignRole($adminRole);
        }
    }
}
