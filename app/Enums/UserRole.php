<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case User = 'user';
    case Owner = 'owner';

    /**
     * Get all backed string values for validation and schema defaults.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get a human-readable display label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::User => 'User',
            self::Owner => 'Owner',
        };
    }

    /**
     * Get the Bootstrap badge class for this role.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Admin => 'bg-danger',
            self::Owner => 'bg-primary',
            self::User => 'bg-secondary',
        };
    }
}
