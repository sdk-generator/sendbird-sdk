<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum MemberActiveMode: string
{
    case Activated = 'activated';
    case All = 'all';
    case Deactivated = 'deactivated';
}
