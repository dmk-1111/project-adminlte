<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Seed the application's database.php
     */
    public function run(): void
    {
        Role::create(['name' => 'Admin', 'slug' => 'admin']);
        Role::create(['name' => 'Editor', 'slug' => 'editor']);
        Role::create(['name' => 'User', 'slug' => 'user']);

        Permission::insert([
            ['name' => 'Create Post', 'slug' => 'create-post'],
            ['name' => 'Edit Post', 'slug' => 'edit-post'],
            ['name' => 'Delete Post', 'slug' => 'delete-post'],
        ]);

    }
}
