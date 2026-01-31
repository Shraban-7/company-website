<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $role = Role::create(['name'=>'Admin']);
        $permission = [
            ['name'=>'User list'],
            ['name'=>'Create user'],
            ['name'=>'Edit user'],
            ['name'=>'Delete user'],
            ['name'=>'Role list'],
            ['name'=>'Create role'],
            ['name'=>'Edit role'],
            ['name'=>'Delete role'],
        ];
        foreach ($permission as $item) {
            Permission::create($item);
        }
        $role->syncPermissions(Permission::all());
        $user = User::first();
        $user->assignRole($role);
    }
}
