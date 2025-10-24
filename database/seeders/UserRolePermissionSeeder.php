<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserRolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
//        $user = \App\Models\User::findOrFail(2);
//
//        $user->roles()->sync([2, 3]);

        $permissions = Permission::pluck('id')->toArray();

        $adminRole = Role::where('name', 'Admin')->first();
        $superAdminRole = Role::where('name', 'Super Admin')->first();
        $adminRole->permissions()->sync($permissions);
        $superAdminRole->permissions()->sync($permissions);
    }
}
