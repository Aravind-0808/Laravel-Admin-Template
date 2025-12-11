<?php

namespace App\Enums;

enum RoleType: string
{
    case ADMIN = 'admin';
    case MANAGER = 'manager';
    case CUSTOMER = 'customer';
    case GUEST = 'guest';
    case VENDOR = 'vendor';

    public function label(): string
    {
        return match($this) {
            self::ADMIN => 'Admin',
            self::MANAGER => 'Manager',
            self::CUSTOMER => 'Customer',
            self::GUEST => 'Guest',
            self::VENDOR => 'Vendor',
        };
    }

    public function permissions(): array
    {
        return match($this) {
            self::ADMIN => ['*'], // All permissions
            self::MANAGER => ['users.view', 'users.edit', 'roles.view'],
            self::CUSTOMER => ['profile.view', 'profile.edit'],
            self::GUEST => ['profile.view'],
            self::VENDOR => ['products.manage', 'orders.view'],
        };
    }

    public static function options(): array
    {
        return array_map(fn($case) => [
            'value' => $case->value,
            'label' => $case->label(),
        ], self::cases());
    }
}
