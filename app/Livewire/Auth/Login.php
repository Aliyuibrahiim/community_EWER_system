<?php

namespace App\Livewire\Auth;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.guest')]
#[Title('Login — Community EWER System')]
class Login extends Component
{
    public string $phone = '';
    public string $password = '';
    public bool $remember = false;

    protected function rules(): array
    {
        return [
            'phone' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    public function login()
    {
        $this->validate();

        $credentials = [
            'phone' => trim($this->phone),
            'password' => $this->password,
        ];

        if (! Auth::attempt($credentials, $this->remember)) {
            $this->addError('phone', 'Invalid phone number or password.');
            return;
        }

        $user = Auth::user();

        if (! $user->isActive()) {
            Auth::logout();
            $this->addError('phone', 'Your account is suspended. Please contact an administrator.');
            return;
        }

        request()->session()->regenerate();

        AuditLog::record('user.logged_in', $user, "{$user->name} logged in.");

        return $this->redirectRoute($user->role->slug->dashboardRoute());
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}