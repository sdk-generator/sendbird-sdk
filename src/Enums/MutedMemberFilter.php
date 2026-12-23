<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum MutedMemberFilter: string
{
    case All = 'all';
    case Muted = 'muted';
    case Unmuted = 'unmuted';
}
