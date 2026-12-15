<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Report a Security Threat</h1>
            <p class="text-sm text-slate-600 mt-1">
                Provide accurate details. Your identity is strictly protected and visible only to authorized personnel.
            </p>
        </div>
        <a href="{{ route('community.dashboard') }}" class="text-sm font-medium text-emerald-700 hover:underline">
            &larr; Back to Dashboard
        </a>
    </div>

    @if ($submittedReference)
        <div class="mb-6 p-5 rounded-xl bg-emerald-50 border border-emerald-200">
            <h2 class="text-base font-bold text-emerald-900">Report Received &amp; Pending Verification</h2>
            <p class="mt-1 text-sm text-emerald-800">
                Your incident report has been recorded. Keep your reference number to track its progress:
            </p>
            <div
                class="mt-3 inline-block px-4 py-2 rounded-lg bg-white border border-emerald-300 font-mono text-lg font-bold text-emerald-800">
                {{ $submittedReference }}
            </div>
            <div class="mt-4">
                <a href="{{ route('community.dashboard') }}"
                    class="inline-flex items-center px-4 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium">
                    Track Report Status
                </a>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <form wire:submit="submit" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700">Incident Type / Category *</label>
                <select wire:model="category_id"
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-emerald-600 focus:outline-none">
                    <option value="">-- Select incident type --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Community *</label>
                    <select wire:model="community_id"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-emerald-600 focus:outline-none">
                        <option value="">-- Select community --</option>
                        @foreach ($communities as $community)
                            <option value="{{ $community->id }}">{{ $community->name }} ({{ $community->lga }})</option>
                        @endforeach
                    </select>
                    @error('community_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Date &amp; Time Observed *</label>
                    <input type="datetime-local" wire:model="incident_datetime"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                    @error('incident_datetime')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Specific Location / Landmark *</label>
                <input type="text" wire:model="location_detail" placeholder="e.g. Behind Sabon Tasha Market Junction"
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                @error('location_detail')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Incident Description *</label>
                <textarea wire:model="description" rows="4"
                    placeholder="Describe what you observed, number of persons involved, direction of movement, or any immediate danger..."
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none"></textarea>
                @error('description')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="px-6 py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold transition">
                    <span wire:loading.remove>Submit Incident Report</span>
                    <span wire:loading>Submitting...</span>
                </button>
            </div>
        </form>
    </div>
</div>
