<?php

namespace App\Livewire\Auth;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\AuditLog;
use App\Models\Community;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.guest')]
#[Title('Register — Community EWER System')]
class Register extends Component
{
    public string $name = '';
    public string $phone = '';
    public string $email = '';
    public string $community_id = '';
    public string $password = '';
    public string $password_confirmation = '';

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'min:10', 'max:20', 'unique:users,phone'],
            'email' => ['nullable', 'email', 'max:150', 'unique:users,email'],
            'community_id' => ['required', 'exists:communities,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function register()
    {
        $validated = $this->validate();

        $communityRole = Role::where('slug', UserRole::COMMUNITY_USER->value)->firstOrFail();

        $user = User::create([
            'name' => $validated['name'],
            'phone' => trim($validated['phone']),
            'email' => $validated['email'] ?: null,
            'community_id' => $validated['community_id'],
            'role_id' => $communityRole->id,
            'status' => UserStatus::ACTIVE->value,
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        request()->session()->regenerate();

        AuditLog::record('user.registered', $user, "Community member {$user->name} registered.");

        return $this->redirectRoute('community.dashboard');
    }

    public function render()
    {
        return view('livewire.auth.register', [
            'communities' => Community::where('is_active', true)->orderBy('name')->get(),
        ]);
    }
}