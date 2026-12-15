<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">My Security Reports</h1>
            <p class="text-sm text-slate-600">Submit new threats and track the live status of your reports.</p>
        </div>
        <a href="{{ route('community.report') }}"
            class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold shadow-sm transition">
            + Report Security Threat
        </a>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Total Reports</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Pending Verification</p>
            <p class="mt-1 text-2xl font-bold text-amber-600">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Active / Responding</p>
            <p class="mt-1 text-2xl font-bold text-blue-600">{{ $stats['active'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Resolved / Closed</p>
            <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $stats['resolved'] }}</p>
        </div>
    </div>

    {{-- Search & Filter --}}
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row gap-3">
        <input type="text" wire:model.live.debounce.300ms="search"
            placeholder="Search by reference number (e.g. EWR-2026-0001) or location..."
            class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">

        <select wire:model.live="statusFilter"
            class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-emerald-600 focus:outline-none">
            <option value="">All Statuses</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}">{{ $status->label() }}</option>
            @endforeach
        </select>
    </div>

    {{-- Reports Table --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">Reference</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Location</th>
                        <th class="px-4 py-3">Verification</th>
                        <th class="px-4 py-3">Case Status</th>
                        <th class="px-4 py-3">Reported</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($incidents as $incident)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-mono font-semibold text-slate-900">
                                {{ $incident->reference_number }}</td>
                            <td class="px-4 py-3">{{ $incident->category->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $incident->location_detail }}</td>
                            <td class="px-4 py-3">
                                <span
                                    class="px-2 py-0.5 rounded-full text-xs font-medium {{ $incident->verification_status->badgeClasses() }}">
                                    {{ $incident->verification_status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="px-2 py-0.5 rounded-full text-xs font-medium {{ $incident->report_status->badgeClasses() }}">
                                    {{ $incident->report_status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-500 text-xs">
                                {{ $incident->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-4 py-3 text-right">
                                <button wire:click="viewIncident({{ $incident->id }})"
                                    class="text-emerald-700 hover:underline font-medium text-xs">
                                    Track Timeline
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500">
                                No incident reports found yet. Click <strong>+ Report Security Threat</strong> to submit
                                one.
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

    {{-- Report Timeline Modal --}}
    @if ($selectedIncident)
        <div class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl max-w-xl w-full p-6 shadow-xl max-h-[85vh] overflow-y-auto space-y-4">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="font-mono text-xs text-slate-500">{{ $selectedIncident->reference_number }}</span>
                        <h2 class="text-lg font-bold text-slate-900">{{ $selectedIncident->category->name }}</h2>
                    </div>
                    <button wire:click="closeModal" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
                </div>

                <div class="flex flex-wrap gap-2">
                    <span
                        class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $selectedIncident->verification_status->badgeClasses() }}">
                        {{ $selectedIncident->verification_status->label() }}
                    </span>
                    <span
                        class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $selectedIncident->report_status->badgeClasses() }}">
                        {{ $selectedIncident->report_status->label() }}
                    </span>
                    @if ($selectedIncident->urgency_level)
                        <span
                            class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $selectedIncident->urgency_level->badgeClasses() }}">
                            Urgency: {{ $selectedIncident->urgency_level->label() }}
                        </span>
                    @endif
                </div>

                <div class="text-sm text-slate-700 space-y-1 bg-slate-50 p-3 rounded-lg">
                    <p><strong>Community:</strong> {{ $selectedIncident->community->name }}
                        ({{ $selectedIncident->community->lga }})</p>
                    <p><strong>Location:</strong> {{ $selectedIncident->location_detail }}</p>
                    <p><strong>Observed:</strong> {{ $selectedIncident->incident_datetime->format('d M Y, H:i') }}</p>
                    <p class="pt-1"><strong>Description:</strong> {{ $selectedIncident->description }}</p>
                </div>

                @if ($selectedIncident->verifications->isNotEmpty())
                    <div>
                        <h3 class="text-xs font-semibold uppercase text-slate-500 mb-2">Verification Updates</h3>
                        @foreach ($selectedIncident->verifications as $verification)
                            <div class="p-3 rounded-lg border border-slate-200 text-xs mb-2">
                                <div class="font-semibold">{{ $verification->decision->label() }} —
                                    {{ $verification->verified_at->format('d M Y, H:i') }}</div>
                                @if ($verification->remarks)
                                    <p class="text-slate-600 mt-1">{{ $verification->remarks }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($selectedIncident->responses->isNotEmpty())
                    <div>
                        <h3 class="text-xs font-semibold uppercase text-slate-500 mb-2">Response Actions</h3>
                        @foreach ($selectedIncident->responses as $response)
                            <div class="p-3 rounded-lg border border-slate-200 text-xs mb-2">
                                <div class="font-semibold">{{ $response->status->label() }} —
                                    {{ $response->created_at->format('d M Y, H:i') }}</div>
                                <p class="text-slate-600 mt-1">{{ $response->action_taken }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
