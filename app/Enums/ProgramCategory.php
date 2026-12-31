<?php

namespace App\Enums;

enum ProgramCategory: string
{
    case Program = 'program';
    case Activity = 'activity';
    case Event = 'event';

    public function label(): string
    {
        return match ($this) {
            self::Program => 'Program',
            self::Activity => 'Aktivitas',
            self::Event => 'Event',
        };
    }
}
