<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Créer les rôles
        $adminRole = Role::create(['name' => 'admin']);
        $moderatorRole = Role::create(['name' => 'moderator']);
        $customerRole = Role::create(['name' => 'customer']);

        // Créer un utilisateur admin par défaut
        $admin = User::create([
            'name' => 'Administrateur',
            'email' => 'kader.sadikou@sodafill-ci.com',
            'password' => bcrypt('password'),
        ]);


        $admin->assignRole($adminRole);
    }
}
