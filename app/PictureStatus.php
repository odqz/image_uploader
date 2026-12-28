<?php

namespace App;

enum PictureStatus: string
{
    CASE Active = 'active';
    CASE Inactive = 'inactive';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Inactive => 'Inactive',
        };
    }
}
