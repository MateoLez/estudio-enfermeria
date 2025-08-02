<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $superadmin = Role::create([
            'name' => 'superadmin',
            'display_name' => 'Super Administrador',
            'description' => 'Acceso a todo',
        ]);

        $user = Role::create([
            'name' => 'user',
            'display_name' => 'Usuario',
            'description' => 'Usuario Normal',
        ]);

        // Dashboard
        $permissions[] = Permission::create([
            'name' => 'dashboard-all',
            'display_name' => 'Vista Dashboard',
            'description' => 'Vista dashboard',
            'group' => 'Dashboard',
        ]);

        $user->givePermissions($permissions);

        // Audits
        $permissions[] = Permission::create([
            'name' => 'audits-all',
            'display_name' => 'Vista Auditorias',
            'description' => 'Vista Auditorias',
            'group' => 'Auditorias',
        ]);

        // Logs
        $permissions[] = Permission::create([
            'name' => 'logs-all',
            'display_name' => 'Vista de Errores',
            'description' => 'Ver errores de lado de Backend',
            'group' => 'Logs - Errores',
        ]);

        // Users
        $permissions[] = Permission::create([
            'name' => 'users-index',
            'display_name' => 'Vista de Usuarios',
            'description' => 'Ver todos los usuarios',
            'group' => 'Usuarios',
        ]);

        $permissions[] = Permission::create([
            'name' => 'users-create',
            'display_name' => 'Crear Usuarios',
            'description' => 'Crear Usuarios',
            'group' => 'Usuarios',
        ]);

        $permissions[] = Permission::create([
            'name' => 'users-assign-rol',
            'display_name' => 'Asignar Rol a usuario',
            'description' => 'Asignar rol a usuario',
            'group' => 'Usuarios',
        ]);

        $permissions[] = Permission::create([
            'name' => 'users-assign-society',
            'display_name' => 'Asignar Sociedad a usuario',
            'description' => 'Asignar Sociedad a usuario',
            'group' => 'Usuarios',
        ]);

        $permissions[] = Permission::create([
            'name' => 'users-delete',
            'display_name' => 'Eliminar Usuario',
            'description' => 'Eliminar Usuario',
            'group' => 'Usuarios',
        ]);
        // End Users

        // Roles
        $permissions[] = Permission::create([
            'name' => 'roles-index',
            'display_name' => 'Vista de Roles',
            'description' => 'Ver todos los roles',
            'group' => 'Roles',
        ]);

        $permissions[] = Permission::create([
            'name' => 'roles-create',
            'display_name' => 'Crear Roles',
            'description' => 'Crear roles',
            'group' => 'Roles',
        ]);

        $permissions[] = Permission::create([
            'name' => 'roles-edit',
            'display_name' => 'Editar Roles',
            'description' => 'Editar Roles',
            'group' => 'Roles',
        ]);

        $permissions[] = Permission::create([
            'name' => 'roles-delete',
            'display_name' => 'Eliminar Roles',
            'description' => 'Eliminar roles',
            'group' => 'Roles',
        ]);
        // End Roles

        $permissions[] = Permission::create([
            'name' => 'mh-history',
            'display_name' => 'Historial',
            'description' => 'Historial',
            'group' => 'Historias Clínicas',
        ]);

        $permissions[] = Permission::create([
            'name' => 'mh-create',
            'display_name' => 'Crear',
            'description' => 'Crear',
            'group' => 'Historias Clínicas',
        ]);

        $superadmin->givePermissions($permissions);

        User::create([ //usa modelo User
            'name' => 'Mateo',
            'lastname' => 'Gonzalez',
            'email' => 'zmateogv@hotmail.com',
            'document_type' => 'CC',
            'document' => '1121969652',
            'sex' => 'male',
            'email_verified_at' => now(),
            'password' => '$2y$10$Sgf6GNza54CTLAdUxnlEkOLyTGZFIX8ZMBLy0//MhEx3LnxLzrp4.',
            'profile_photo_path' => 'storage/profile_photo/default_male.jpg',
        ])->addRole($superadmin);

    }
}
