<?php

namespace App\Livewire\Community;

use App\Enums\ReportStatus;
use App\Enums\VerificationStatus;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Community;
use App\Models\Incident;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Report Security Threat — EWER System')]
class SubmitReport extends Component
{
    public string $category_id = '';
    public string $community_id = '';
    public string $location_detail = '';
    public string $incident_datetime = '';
    public string $description = '';

    public ?string $submittedReference = null;

    public function mount(): void
    {
        $this->community_id = (string) (auth()->user()->community_id ?? '');
        $this->incident_datetime = now()->format('Y-m-d\TH:i');
    }

    protected function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'community_id' => ['required', 'exists:communities,id'],
            'location_detail' => ['required', 'string', 'min:3', 'max:255'],
            'incident_datetime' => ['required', 'date', 'before_or_equal:now'],
            'description' => ['required', 'string', 'min:15', 'max:3000'],
        ];
    }

    public function submit(): void
    {
        $validated = $this->validate();

        $incident = Incident::create([
            'reference_number' => Incident::generateReferenceNumber(),
            'user_id' => auth()->id(),
            'community_id' => $validated['community_id'],
            'category_id' => $validated['category_id'],
            'location_detail' => trim($validated['location_detail']),
            'incident_datetime' => $validated['incident_datetime'],
            'description' => trim($validated['description']),
            'urgency_level' => null,
            'verification_status' => VerificationStatus::PENDING->value,
            'report_status' => ReportStatus::REPORTED->value,
        ]);

        AuditLog::record(
            'incident.submitted',
            $incident,
            "Incident {$incident->reference_number} submitted."
        );

        $this->submittedReference = $incident->reference_number;

        $this->reset(['category_id', 'location_detail', 'description']);
        $this->incident_datetime = now()->format('Y-m-d\TH:i');
    }

    public function render()
    {
        return view('livewire.community.submit-report', [
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'communities' => Community::where('is_active', true)->orderBy('name')->get(),
        ])->layout('components.layouts.app');
    }
}