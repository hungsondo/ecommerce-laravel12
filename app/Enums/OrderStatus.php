<?php

namespace App\Enums;

enum OrderStatus: int
{
    case Pending = 0;
    case Confirmed = 1;
    case Processing = 2;
    case Shipping = 3;
    case Delivered = 4;
    case Cancelled = 5;
    case Failed = 6;
    case Refunded = 7;

    public function label(): string
    {
        return match($this) {
            self::Pending => 'Pending',
            self::Confirmed => 'Confirmed',
            self::Processing => 'Processing',
            self::Shipping => 'Shipping',
            self::Delivered => 'Delivered',
            self::Cancelled => 'Cancelled',
            self::Failed => 'Failed',
            self::Refunded => 'Refunded',
        };
    }
}
