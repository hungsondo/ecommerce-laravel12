<?php

namespace App\Enums;

enum ProductStatus: int
{
    case Inactive = 0;
    case Active = 1;
    case Archived = 2;

    public function label(): string
    {
        return match($this) {
            self::Inactive => 'Inactive',
            self::Active => 'Active',
            self::Archived => 'Archived',
        };
    }
}
