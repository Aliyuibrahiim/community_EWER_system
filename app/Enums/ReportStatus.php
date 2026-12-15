<?php

namespace App\Enums;

enum ReportStatus: string
{
    case REPORTED = 'reported';
    case UNDER_REVIEW = 'under_review';
    case VERIFIED = 'verified';
    case ASSIGNED = 'assigned';
    case RESPONDING = 'responding';
    case RESOLVED = 'resolved';
    case CLOSED = 'closed';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::REPORTED => 'Reported',
            self::UNDER_REVIEW => 'Under Review',
            self::VERIFIED => 'Verified',
            self::ASSIGNED => 'Assigned',
            self::RESPONDING => 'Responding',
            self::RESOLVED => 'Resolved',
            self::CLOSED => 'Closed',
            self::REJECTED => 'Rejected',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::REPORTED => 'bg-slate-100 text-slate-700',
            self::UNDER_REVIEW => 'bg-purple-100 text-purple-800',
            self::VERIFIED => 'bg-blue-100 text-blue-800',
            self::ASSIGNED => 'bg-indigo-100 text-indigo-800',
            self::RESPONDING => 'bg-amber-100 text-amber-800',
            self::RESOLVED => 'bg-emerald-100 text-emerald-800',
            self::CLOSED => 'bg-gray-200 text-gray-800',
            self::REJECTED => 'bg-red-100 text-red-800',
        };
    }

    public static function responderStatuses(): array
    {
        return [
            self::ASSIGNED,
            self::RESPONDING,
            self::RESOLVED,
            self::CLOSED,
        ];
    }
}