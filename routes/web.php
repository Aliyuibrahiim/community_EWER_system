<?php

use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Community\Dashboard as CommunityDashboard;
use App\Livewire\Community\SubmitReport;
use App\Livewire\Responder\Dashboard as ResponderDashboard;
use App\Livewire\Verifier\Dashboard as VerifierDashboard;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route(Auth::user()->role->slug->dashboardRoute());
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

Route::post('/logout', function (Request $request) {
    if (Auth::check()) {
        AuditLog::record('user.logged_out', Auth::user(), Auth::user()->name . ' logged out.');
    }

    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:community_user'])->prefix('community')->name('community.')->group(function () {
    Route::get('/dashboard', CommunityDashboard::class)->name('dashboard');
    Route::get('/report', SubmitReport::class)->name('report');
});

Route::middleware(['auth', 'role:verifier'])->prefix('verifier')->name('verifier.')->group(function () {
    Route::get('/dashboard', VerifierDashboard::class)->name('dashboard');
});

Route::middleware(['auth', 'role:responder'])->prefix('responder')->name('responder.')->group(function () {
    Route::get('/dashboard', ResponderDashboard::class)->name('dashboard');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
});