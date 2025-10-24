<?php

namespace App\Enums;

enum ProductVariantStatus: int
{
    case Inactive = 0;
    case Active = 1;
    case OutOfStock = 2;
    case DisContinued = 3;

    public function label(): string
    {
        return match($this) {
            self::Inactive => 'Inactive',
            self::Active => 'Active',
            self::OutOfStock => 'Out of stock',
            self::DisContinued => 'Discontinued',
        };
    }
}
