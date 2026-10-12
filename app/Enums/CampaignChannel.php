<?php

namespace App\Enums;

enum CampaignChannel: string
{
    case Social = 'social';
    case Search = 'search';
    case Email = 'email';
    case Ooh = 'ooh';
    case Tv = 'tv';

    public function label(): string
    {
        return match($this) {
            self::Social => 'Social',
            self::Search => 'Search',
            self::Email => 'Email',
            self::Ooh => 'Out-of-Home',
            self::Tv => 'TV',
        };
    }
}