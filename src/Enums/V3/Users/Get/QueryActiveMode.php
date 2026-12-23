<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums\V3\Users\Get;

enum QueryActiveMode: string
{
    case Activated = 'activated';
    case All = 'all';
    case Deactivated = 'deactivated';
}
