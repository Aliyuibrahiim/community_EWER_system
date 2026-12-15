<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Community EWER System' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased" x-data="{ sidebarOpen: false }">
    @php
        $user = auth()->user();
        $role = $user->role?->slug;
        $unreadAlerts =
            $role === \App\Enums\UserRole::RESPONDER ? $user->alerts()->where('is_read', false)->count() : 0;
    @endphp

    {{-- Mobile Backdrop --}}
    <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden" style="display: none;"></div>

    {{-- Sidebar --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-100 flex flex-col transition-transform duration-200 lg:translate-x-0">
        {{-- Brand --}}
        <div class="h-16 flex items-center justify-between px-5 border-b border-slate-800">
            <a href="{{ route($role->dashboardRoute()) }}" class="flex items-center space-x-2.5">
                <span
                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-600 text-white font-bold text-sm">
                    EW
                </span>
                <div>
                    <div class="font-bold text-sm tracking-tight text-white">EWER System</div>
                    <div class="text-[11px] text-slate-400">Early Warning &amp; Response</div>
                </div>
            </a>
            <button @click="sidebarOpen = false"
                class="lg:hidden text-slate-400 hover:text-white text-xl">&times;</button>
        </div>

        {{-- Role Navigation --}}
        <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto text-sm">
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                {{ $role->label() }}
            </p>

            @if ($role === \App\Enums\UserRole::COMMUNITY_USER)
                <a href="{{ route('community.dashboard') }}"
                    class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('community.dashboard') ? 'bg-emerald-700 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    My Reports
                </a>
                <a href="{{ route('community.report') }}"
                    class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('community.report') ? 'bg-emerald-700 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    + Report Security Threat
                </a>
            @elseif ($role === \App\Enums\UserRole::VERIFIER)
                <a href="{{ route('verifier.dashboard') }}"
                    class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('verifier.dashboard') ? 'bg-emerald-700 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Verification Queue
                </a>
            @elseif ($role === \App\Enums\UserRole::RESPONDER)
                <a href="{{ route('responder.dashboard') }}"
                    class="flex items-center justify-between px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('responder.dashboard') ? 'bg-emerald-700 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>Alerts &amp; Responses</span>
                    @if ($unreadAlerts > 0)
                        <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-red-600 text-white">
                            {{ $unreadAlerts }}
                        </span>
                    @endif
                </a>
            @elseif ($role === \App\Enums\UserRole::ADMIN)
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-700 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Overview
                </a>
                @if (Route::has('admin.incidents'))
                    <a href="{{ route('admin.incidents') }}"
                        class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.incidents') ? 'bg-emerald-700 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Incident Records
                    </a>
                @endif
                @if (Route::has('admin.users'))
                    <a href="{{ route('admin.users') }}"
                        class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.users') ? 'bg-emerald-700 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Users
                    </a>
                @endif
                @if (Route::has('admin.communities'))
                    <a href="{{ route('admin.communities') }}"
                        class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.communities') ? 'bg-emerald-700 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Communities
                    </a>
                @endif
                @if (Route::has('admin.categories'))
                    <a href="{{ route('admin.categories') }}"
                        class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.categories') ? 'bg-emerald-700 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Incident Categories
                    </a>
                @endif
                @if (Route::has('admin.audit-logs'))
                    <a href="{{ route('admin.audit-logs') }}"
                        class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.audit-logs') ? 'bg-emerald-700 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Audit Logs
                    </a>
                @endif
            @endif
        </nav>

        {{-- Sidebar Footer (User + Logout) --}}
        <div class="p-4 border-t border-slate-800">
            <div class="mb-3">
                <div class="text-sm font-semibold text-white truncate">{{ $user->name }}</div>
                <div class="text-xs text-slate-400 truncate">{{ $user->phone }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full py-2 px-3 rounded-lg bg-slate-800 hover:bg-red-600 text-xs font-semibold text-slate-200 hover:text-white transition">
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content Wrapper --}}
    <div class="lg:pl-64 flex flex-col min-h-screen">
        {{-- Top Bar --}}
        <header
            class="sticky top-0 z-30 h-16 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100"
                    aria-label="Open menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <span class="text-sm font-semibold text-slate-700">
                    {{ $title ?? 'Dashboard' }}
                </span>
            </div>

            <span
                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200">
                {{ $role->label() }}
            </span>
        </header>

        {{-- Page Body --}}
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
            @if (session('success'))
                <div class="mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>

</html>
