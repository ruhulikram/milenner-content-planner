<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'User',
                'slug' => 'user',
                'permissions' => [
                    'content.create',
                    'content.read.own',
                    'content.update.own',
                    'content.delete.own',
                    'plan.create',
                    'plan.read.own',
                    'plan.update.own',
                    'plan.delete.own',
                    'report.read.own',
                ],
            ],
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'permissions' => [
                    'content.create',
                    'content.read.all',
                    'content.update.all',
                    'content.delete.all',
                    'plan.create',
                    'plan.read.all',
                    'plan.update.all',
                    'plan.delete.all',
                    'report.read.all',
                    'user.create',
                    'user.read',
                    'user.update',
                    'user.delete',
                ],
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}
