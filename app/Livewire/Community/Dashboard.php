<?php

namespace App\Livewire\Community;

use App\Enums\ReportStatus;
use App\Enums\VerificationStatus;
use App\Models\Incident;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Community Dashboard — EWER System')]
class Dashboard extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';
    public ?int $selectedIncidentId = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function viewIncident(int $id): void
    {
        $this->selectedIncidentId = $id;
    }

    public function closeModal(): void
    {
        $this->selectedIncidentId = null;
    }

    public function render()
    {
        $userId = auth()->id();

        $baseQuery = Incident::where('user_id', $userId);

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('verification_status', VerificationStatus::PENDING->value)->count(),
            'active' => (clone $baseQuery)->whereIn('report_status', [
                ReportStatus::VERIFIED->value,
                ReportStatus::ASSIGNED->value,
                ReportStatus::RESPONDING->value,
            ])->count(),
            'resolved' => (clone $baseQuery)->whereIn('report_status', [
                ReportStatus::RESOLVED->value,
                ReportStatus::CLOSED->value,
            ])->count(),
        ];

        $incidents = Incident::with(['category', 'community'])
            ->where('user_id', $userId)
            ->when($this->search !== '', function ($q) {
                $q->where(function ($sub) {
                    $sub->where('reference_number', 'like', "%{$this->search}%")
                        ->orWhere('location_detail', 'like', "%{$this->search}%");
                });
            })
            ->when($this->statusFilter !== '', fn ($q) => $q->where('report_status', $this->statusFilter))
            ->latest()
            ->paginate(10);

        $selectedIncident = $this->selectedIncidentId
            ? Incident::with(['category', 'community', 'verifications', 'responses.responder'])
                ->where('user_id', $userId)
                ->find($this->selectedIncidentId)
            : null;

        return view('livewire.community.dashboard', [
            'stats' => $stats,
            'incidents' => $incidents,
            'selectedIncident' => $selectedIncident,
            'statuses' => ReportStatus::cases(),
        ])->layout('components.layouts.app');
    }
}