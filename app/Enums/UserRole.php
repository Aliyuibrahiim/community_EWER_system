<?php

namespace App\Enums;

enum UserRole: string
{
    case COMMUNITY_USER = 'community_user';
    case VERIFIER = 'verifier';
    case RESPONDER = 'responder';
    case ADMIN = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::COMMUNITY_USER => 'Community User',
            self::VERIFIER => 'Verifier',
            self::RESPONDER => 'Security Responder',
            self::ADMIN => 'Administrator',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::COMMUNITY_USER => 'community.dashboard',
            self::VERIFIER => 'verifier.dashboard',
            self::RESPONDER => 'responder.dashboard',
            self::ADMIN => 'admin.dashboard',
        };
    }
}