<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Community;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $community = Community::first();
        $roles = Role::all()->keyBy(fn ($role) => $role->slug->value);

        $users = [
            [
                'name' => 'System Administrator',
                'phone' => '08000000001',
                'email' => 'admin@ewer.local',
                'password' => Hash::make('password123'),
                'role_id' => $roles[UserRole::ADMIN->value]->id,
                'community_id' => null,
                'agency' => 'EWER Secretariat',
                'status' => UserStatus::ACTIVE->value,
            ],
            [
                'name' => 'Community Verifier',
                'phone' => '08000000002',
                'email' => 'verifier@ewer.local',
                'password' => Hash::make('password123'),
                'role_id' => $roles[UserRole::VERIFIER->value]->id,
                'community_id' => $community?->id,
                'agency' => 'Community Peace Committee',
                'status' => UserStatus::ACTIVE->value,
            ],
            [
                'name' => 'Security Responder',
                'phone' => '08000000003',
                'email' => 'responder@ewer.local',
                'password' => Hash::make('password123'),
                'role_id' => $roles[UserRole::RESPONDER->value]->id,
                'community_id' => $community?->id,
                'agency' => 'Nigeria Police Force (Divisional HQ)',
                'status' => UserStatus::ACTIVE->value,
            ],
            [
                'name' => 'Sample Community Member',
                'phone' => '08000000004',
                'email' => 'member@ewer.local',
                'password' => Hash::make('password123'),
                'role_id' => $roles[UserRole::COMMUNITY_USER->value]->id,
                'community_id' => $community?->id,
                'agency' => null,
                'status' => UserStatus::ACTIVE->value,
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(['phone' => $user['phone']], $user);
        }
    }
}