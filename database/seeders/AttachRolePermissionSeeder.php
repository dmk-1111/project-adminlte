<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Role;
use App\Models\User;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class AttachRolePermissionSeeder extends Seeder
{
    /**
     * Seed the application's database.php
     */
    public function run(): void
    {
        // Get admin role (fail-safe)
        $adminRole = Role::where('slug', 'admin')->firstOrFail();

        // Attach permissions to admin role
        $permissions = Permission::whereIn('slug', [
            'create-post',
            'edit-post',
            'delete-post',
        ])->pluck('id');

        $adminRole->permissions()->sync($permissions);

        // Attach admin role to user
        $user = User::where('email', 'admin@mail.com')->firstOrFail();

        $user->roles()->sync([$adminRole->id]);
    }

}
