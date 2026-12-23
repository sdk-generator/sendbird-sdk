<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum ListModel: string
{
    case BlockedByMe = 'blocked_by_me';
    case BlockingMe = 'blocking_me';
}
