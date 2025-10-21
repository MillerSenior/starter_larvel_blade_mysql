<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Regular = 'regular';
    
    public function label(): string
    {
        return match($this) {
            self::Admin => 'Administrator',
            self::Regular => 'Regular User',
        };
    }
}

