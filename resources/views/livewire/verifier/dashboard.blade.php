<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Verification &amp; Classification Queue</h1>
        <p class="text-sm text-slate-600">Review community reports, verify credibility, classify urgency, and trigger
            responder alerts.</p>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Pending Review</p>
            <p class="mt-1 text-2xl font-bold text-amber-600">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Further Investigation</p>
            <p class="mt-1 text-2xl font-bold text-purple-600">{{ $stats['investigating'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Verified</p>
            <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $stats['verified'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Rejected</p>
            <p class="mt-1 text-2xl font-bold text-red-600">{{ $stats['rejected'] }}</p>
        </div>
    </div>

    {{-- Filter Tabs & Search --}}
    <div
        class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2 text-xs font-medium">
            @foreach ([
        'pending' => 'Pending',
        'requires_further_investigation' => 'Further Investigation',
        'verified' => 'Verified',
        'rejected' => 'Rejected',
        'all' => 'All Reports',
    ] as $key => $label)
                <button wire:click="$set('filterStatus', '{{ $key }}')"
                    class="px-3 py-1.5 rounded-lg transition {{ $filterStatus === $key ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <input type="text" wire:model.live.debounce.300ms="search"
            placeholder="Search reference, location, or description..."
            class="lg:w-72 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
    </div>

    {{-- Queue Table --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">Reference</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Community &amp; Location</th>
                        <th class="px-4 py-3">Urgency</th>
                        <th class="px-4 py-3">Verification</th>
                        <th class="px-4 py-3">Submitted</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($incidents as $incident)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-mono font-semibold text-slate-900">
                                {{ $incident->reference_number }}</td>
                            <td class="px-4 py-3">{{ $incident->category->name }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-800">{{ $incident->community->name }}</div>
                                <div class="text-xs text-slate-500">{{ $incident->location_detail }}</div>
                            </td>
                            <td class="px-4 py-3">
                                @if ($incident->urgency_level)
                                    <span
                                        class="px-2 py-0.5 rounded-full text-xs font-medium {{ $incident->urgency_level->badgeClasses() }}">
                                        {{ $incident->urgency_level->label() }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">Unassigned</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="px-2 py-0.5 rounded-full text-xs font-medium {{ $incident->verification_status->badgeClasses() }}">
                                    {{ $incident->verification_status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500">
                                {{ $incident->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-4 py-3 text-right">
                                <button wire:click="openReview({{ $incident->id }})"
                                    class="px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold">
                                    Review
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500">
                                No reports in this queue.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $incidents->links() }}
        </div>
    </div>

    {{-- Verification Modal --}}
    @if ($reviewingIncident)
        <div class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl max-w-2xl w-full p-6 shadow-xl max-h-[90vh] overflow-y-auto space-y-5">
                <div class="flex justify-between items-start">
                    <div>
                        <span
                            class="font-mono text-xs text-slate-500">{{ $reviewingIncident->reference_number }}</span>
                        <h2 class="text-lg font-bold text-slate-900">Verify &amp; Classify Report</h2>
                    </div>
                    <button wire:click="closeReview"
                        class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
                </div>

                {{-- Incident & Reporter Details (Authorized Verifier View) --}}
                <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 text-sm space-y-1.5">
                    <p><strong>Reporter:</strong> {{ $reviewingIncident->reporter->name }}
                        ({{ $reviewingIncident->reporter->phone }})</p>
                    <p><strong>Community:</strong> {{ $reviewingIncident->community->name }}
                        ({{ $reviewingIncident->community->lga }})</p>
                    <p><strong>Location:</strong> {{ $reviewingIncident->location_detail }}</p>
                    <p><strong>Observed At:</strong> {{ $reviewingIncident->incident_datetime->format('d M Y, H:i') }}
                    </p>
                    <p class="pt-1"><strong>Description:</strong> {{ $reviewingIncident->description }}</p>
                </div>

                <form wire:submit="submitReview" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Verification Decision *</label>
                        <select wire:model.live="decision"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-emerald-600 focus:outline-none">
                            <option value="verified">Verified</option>
                            <option value="requires_further_investigation">Requires Further Investigation</option>
                            <option value="rejected">Rejected</option>
                        </select>
                        @error('decision')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    @if ($decision === 'verified')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Incident Category *</label>
                                <select wire:model.live="category_id"
                                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-emerald-600 focus:outline-none">
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700">
                                    Urgency Level *
                                    @if ($suggestedUrgencyLabel)
                                        <span class="text-xs font-normal text-emerald-700">(Suggested:
                                            {{ $suggestedUrgencyLabel }})</span>
                                    @endif
                                </label>
                                <select wire:model.live="urgency_level"
                                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-emerald-600 focus:outline-none">
                                    @foreach ($urgencies as $urgency)
                                        <option value="{{ $urgency->value }}">{{ $urgency->label() }}</option>
                                    @endforeach
                                </select>
                                @error('urgency_level')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        @if (in_array($urgency_level, ['high', 'critical'], true))
                            <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-xs text-red-800">
                                <strong>Auto-Alert Active:</strong> Saving this as
                                <strong>{{ strtoupper($urgency_level) }}</strong> will immediately alert all active
                                Security Responders.
                            </div>
                        @else
                            <div class="p-3 rounded-lg bg-blue-50 border border-blue-200 text-xs text-blue-800">
                                <strong>Routine Monitoring:</strong> Low/Medium incidents are queued for monitoring
                                without triggering an emergency alert.
                            </div>
                        @endif
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Verification Remarks</label>
                        <textarea wire:model="remarks" rows="3"
                            placeholder="Add notes on how this report was verified or why it was rejected..."
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none"></textarea>
                        @error('remarks')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeReview"
                            class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold">
                            Save Decision
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
