<?php

namespace App\Livewire\Verifier;

use App\Enums\ReportStatus;
use App\Enums\UrgencyLevel;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Enums\VerificationStatus;
use App\Models\Alert;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Incident;
use App\Models\User;
use App\Models\Verification;
use App\Notifications\HighUrgencyAlertNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Verifier Dashboard — EWER System')]
class Dashboard extends Component
{
    use WithPagination;

    public string $filterStatus = 'pending';
    public string $search = '';

    // Review modal state
    public ?int $reviewingId = null;
    public string $decision = '';
    public string $category_id = '';
    public string $urgency_level = '';
    public ?string $suggestedUrgencyLabel = null;
    public string $remarks = '';

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openReview(int $incidentId): void
    {
        $incident = Incident::with('category')->findOrFail($incidentId);

        $this->reviewingId = $incident->id;
        $this->category_id = (string) $incident->category_id;
        $this->decision = VerificationStatus::VERIFIED->value;

        $suggested = $incident->category->suggested_urgency;
        $this->urgency_level = ($incident->urgency_level ?? $suggested)->value;
        $this->suggestedUrgencyLabel = $suggested->label();
        $this->remarks = '';
        $this->resetErrorBag();
    }

    public function updatedCategoryId(string $value): void
    {
        $category = Category::find($value);

        if ($category) {
            $this->urgency_level = $category->suggested_urgency->value;
            $this->suggestedUrgencyLabel = $category->suggested_urgency->label();
        }
    }

    public function closeReview(): void
    {
        $this->reset(['reviewingId', 'decision', 'category_id', 'urgency_level', 'suggestedUrgencyLabel', 'remarks']);
    }

    public function submitReview(): void
    {
        $this->validate([
            'decision' => ['required', 'in:verified,rejected,requires_further_investigation'],
            'category_id' => ['required_if:decision,verified', 'exists:categories,id'],
            'urgency_level' => ['required_if:decision,verified', 'in:low,medium,high,critical'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $incident = Incident::with(['category', 'community'])->findOrFail($this->reviewingId);
        $decisionEnum = VerificationStatus::from($this->decision);
        $alertsSent = 0;

        DB::transaction(function () use ($incident, $decisionEnum, &$alertsSent) {
            Verification::create([
                'incident_id' => $incident->id,
                'verifier_id' => auth()->id(),
                'decision' => $decisionEnum->value,
                'remarks' => trim($this->remarks) ?: null,
                'verified_at' => now(),
            ]);

            if ($decisionEnum === VerificationStatus::REJECTED) {
                $incident->update([
                    'verification_status' => VerificationStatus::REJECTED->value,
                    'report_status' => ReportStatus::REJECTED->value,
                ]);
            } elseif ($decisionEnum === VerificationStatus::FURTHER_INVESTIGATION) {
                $incident->update([
                    'verification_status' => VerificationStatus::FURTHER_INVESTIGATION->value,
                    'report_status' => ReportStatus::UNDER_REVIEW->value,
                ]);
            } else {
                $urgencyEnum = UrgencyLevel::from($this->urgency_level);

                $incident->update([
                    'category_id' => $this->category_id,
                    'urgency_level' => $urgencyEnum->value,
                    'verification_status' => VerificationStatus::VERIFIED->value,
                    'report_status' => ReportStatus::VERIFIED->value,
                ]);

                $incident->refresh()->load(['category', 'community']);

                // FR8: Automatic alerts for High or Critical verified incidents
                if ($urgencyEnum->requiresImmediateAlert()) {
                    $responders = User::whereHas('role', fn ($q) => $q->where('slug', UserRole::RESPONDER->value))
                        ->where('status', UserStatus::ACTIVE->value)
                        ->get();

                    $message = strtoupper($urgencyEnum->label()) . " ALERT: {$incident->category->name} reported at {$incident->location_detail}, {$incident->community->name} (Ref: {$incident->reference_number}).";

                    foreach ($responders as $responder) {
                        Alert::create([
                            'incident_id' => $incident->id,
                            'recipient_id' => $responder->id,
                            'message' => $message,
                            'is_read' => false,
                            'sent_at' => now(),
                        ]);
                        $alertsSent++;

                        if ($responder->email) {
                            try {
                                $responder->notify(new HighUrgencyAlertNotification($incident));
                            } catch (\Throwable $e) {
                                Log::warning("Alert email failed for responder {$responder->id}: {$e->getMessage()}");
                            }
                        }
                    }

                    AuditLog::record(
                        'alert.dispatched',
                        $incident,
                        "Dispatched {$alertsSent} responder alert(s) for {$incident->reference_number} ({$urgencyEnum->label()})."
                    );
                }
            }

            AuditLog::record(
                'incident.verified',
                $incident,
                "Verifier marked {$incident->reference_number} as {$decisionEnum->label()}.",
                [
                    'decision' => $decisionEnum->value,
                    'urgency_level' => $incident->urgency_level?->value,
                ]
            );
        });

        $flash = "Report {$incident->reference_number} updated to {$decisionEnum->label()}.";
        if ($alertsSent > 0) {
            $flash .= " Immediate alert sent to {$alertsSent} responder(s).";
        }

        session()->flash('success', $flash);
        $this->closeReview();
    }

    public function render()
    {
        $stats = [
            'pending' => Incident::where('verification_status', VerificationStatus::PENDING->value)->count(),
            'investigating' => Incident::where('verification_status', VerificationStatus::FURTHER_INVESTIGATION->value)->count(),
            'verified' => Incident::where('verification_status', VerificationStatus::VERIFIED->value)->count(),
            'rejected' => Incident::where('verification_status', VerificationStatus::REJECTED->value)->count(),
        ];

        $incidents = Incident::with(['reporter', 'category', 'community'])
            ->when($this->filterStatus !== 'all', fn ($q) => $q->where('verification_status', $this->filterStatus))
            ->when($this->search !== '', function ($q) {
                $q->where(function ($sub) {
                    $sub->where('reference_number', 'like', "%{$this->search}%")
                        ->orWhere('location_detail', 'like', "%{$this->search}%")
                        ->orWhere('description', 'like', "%{$this->search}%");
                });
            })
            ->latest()
            ->paginate(10);

        $reviewingIncident = $this->reviewingId
            ? Incident::with(['reporter', 'category', 'community', 'verifications.verifier'])->find($this->reviewingId)
            : null;

        return view('livewire.verifier.dashboard', [
            'stats' => $stats,
            'incidents' => $incidents,
            'reviewingIncident' => $reviewingIncident,
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'urgencies' => UrgencyLevel::cases(),
        ])->layout('components.layouts.app');
    }
}