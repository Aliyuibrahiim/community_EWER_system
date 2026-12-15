<div>
    <h2 class="text-lg font-semibold text-slate-900 mb-1">Create Community Account</h2>
    <p class="text-xs text-slate-500 mb-6">Register to report and track security incidents in your community.</p>

    <form wire:submit="register" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-slate-700">Full Name</label>
            <input type="text" wire:model="name" placeholder="e.g. Musa Ibrahim"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
            @error('name')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Phone Number</label>
            <input type="text" wire:model="phone" placeholder="e.g. 08012345678"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
            @error('phone')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Community</label>
            <select wire:model="community_id"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-emerald-600 focus:outline-none">
                <option value="">-- Select your community --</option>
                @foreach ($communities as $community)
                    <option value="{{ $community->id }}">{{ $community->name }} ({{ $community->lga }})</option>
                @endforeach
            </select>
            @error('community_id')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Email Address <span
                    class="text-slate-400">(optional)</span></label>
            <input type="email" wire:model="email" placeholder="you@example.com"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
            @error('email')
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

        <div>
            <label class="block text-sm font-medium text-slate-700">Confirm Password</label>
            <input type="password" wire:model="password_confirmation"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
        </div>

        <button type="submit"
            class="w-full py-2.5 px-4 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold transition">
            <span wire:loading.remove>Register Account</span>
            <span wire:loading>Creating account...</span>
        </button>
    </form>

    <p class="mt-5 text-center text-xs text-slate-600">
        Already registered?
        <a href="{{ route('login') }}" class="font-semibold text-emerald-700 hover:underline">Sign in here</a>
    </p>
</div>
