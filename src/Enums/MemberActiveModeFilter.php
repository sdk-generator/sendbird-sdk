<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum MemberActiveModeFilter: string
{
    case Activated = 'activated';
    case Deactivated = 'deactivated';
}
