<?php

namespace App\Enums;

enum OrderStatus:string {
    case Pending = 'در حال بررسی';
    case Processing = 'در حال پردازش';

    case Sending = 'در حال ارسال';

    case Sent = ' ارسال شده';
    
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->name] = $case->value; // key = نام case, value = فارسی
        }
        return $options;
    }
}