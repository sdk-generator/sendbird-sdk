<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum ActiveMode: string
{
    case Activated = 'activated';
    case All = 'all';
    case Deactivated = 'deactivated';
}
