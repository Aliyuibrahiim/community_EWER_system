<?php

namespace App\Enums;

enum VerificationStatus: string
{
    case PENDING = 'pending';
    case VERIFIED = 'verified';
    case REJECTED = 'rejected';
    case FURTHER_INVESTIGATION = 'requires_further_investigation';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending Verification',
            self::VERIFIED => 'Verified',
            self::REJECTED => 'Rejected',
            self::FURTHER_INVESTIGATION => 'Requires Further Investigation',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::PENDING => 'bg-yellow-100 text-yellow-800',
            self::VERIFIED => 'bg-emerald-100 text-emerald-800',
            self::REJECTED => 'bg-red-100 text-red-800',
            self::FURTHER_INVESTIGATION => 'bg-purple-100 text-purple-800',
        };
    }
}