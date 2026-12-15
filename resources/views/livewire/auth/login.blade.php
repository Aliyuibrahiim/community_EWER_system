<div>
    <h2 class="text-lg font-semibold text-slate-900 mb-1">Sign In</h2>
    <p class="text-xs text-slate-500 mb-6">Enter your registered phone number and password.</p>

    @if (session('error'))
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-xs text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <form wire:submit="login" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-slate-700">Phone Number</label>
            <input type="text" wire:model="phone" placeholder="e.g. 08000000001"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
            @error('phone')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Password</label>
            <input type="password" wire:model="password"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
            @error('password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center space-x-2 text-xs text-slate-600">
            <input type="checkbox" wire:model="remember" class="rounded border-slate-300 text-emerald-700">
            <span>Keep me signed in</span>
        </label>

        <button type="submit"
            class="w-full py-2.5 px-4 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold transition">
            <span wire:loading.remove>Sign In</span>
            <span wire:loading>Signing in...</span>
        </button>
    </form>

    <p class="mt-5 text-center text-xs text-slate-600">
        New community member?
        <a href="{{ route('register') }}" class="font-semibold text-emerald-700 hover:underline">Register here</a>
    </p>
</div>
