<?php

namespace App\Models;

use App\Enums\ReportStatus;
use App\Enums\UrgencyLevel;
use App\Enums\VerificationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Incident extends Model
{
    protected $fillable = [
        'reference_number',
        'user_id',
        'community_id',
        'category_id',
        'description',
        'location_detail',
        'incident_datetime',
        'urgency_level',
        'verification_status',
        'report_status',
    ];

    protected function casts(): array
    {
        return [
            'incident_datetime' => 'datetime',
            'urgency_level' => UrgencyLevel::class,
            'verification_status' => VerificationStatus::class,
            'report_status' => ReportStatus::class,
        ];
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function community(): BelongsTo
    {
        return $this->belongsTo(Community::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(Verification::class);
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(IncidentResponse::class);
    }

    public static function generateReferenceNumber(): string
    {
        $year = now()->format('Y');
        $prefix = "EWR-{$year}-";
        $latest = static::where('reference_number', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->value('reference_number');

        $nextNumber = $latest ? ((int) substr($latest, strlen($prefix))) + 1 : 1;

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}