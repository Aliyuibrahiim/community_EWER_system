<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'slug' => UserRole::COMMUNITY_USER->value,
                'name' => UserRole::COMMUNITY_USER->label(),
                'description' => 'Registered community member who submits and tracks incident reports.',
            ],
            [
                'slug' => UserRole::VERIFIER->value,
                'name' => UserRole::VERIFIER->label(),
                'description' => 'Authorized personnel who reviews, verifies, categorizes and classifies reports.',
            ],
            [
                'slug' => UserRole::RESPONDER->value,
                'name' => UserRole::RESPONDER->label(),
                'description' => 'Security responder who receives alerts and records response actions.',
            ],
            [
                'slug' => UserRole::ADMIN->value,
                'name' => UserRole::ADMIN->label(),
                'description' => 'System administrator who manages users, communities, categories and audit logs.',
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['slug' => $role['slug']], $role);
        }
    }
}