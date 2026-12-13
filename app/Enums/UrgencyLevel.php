<?php

namespace App\Enums;

enum UrgencyLevel: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';
    case CRITICAL = 'critical';

    public function label(): string
    {
        return match ($this) {
            self::LOW => 'Low',
            self::MEDIUM => 'Medium',
            self::HIGH => 'High',
            self::CRITICAL => 'Critical',
        };
    }

    public function requiresImmediateAlert(): bool
    {
        return in_array($this, [self::HIGH, self::CRITICAL], true);
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::LOW => 'bg-slate-100 text-slate-700',
            self::MEDIUM => 'bg-amber-100 text-amber-800',
            self::HIGH => 'bg-orange-100 text-orange-800',
            self::CRITICAL => 'bg-red-100 text-red-800',
        };
    }
}