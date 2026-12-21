<?php

namespace App\Enums;

enum UserRole: string
{
    case Customer = 'customer';
    case SuperAdmin = 'super_admin';

    public function dashboardRouteName(): string
    {
        return match ($this) {
            self::Customer => 'customer.dashboard',
            self::SuperAdmin => 'super-admin.dashboard',
        };
    }
}
