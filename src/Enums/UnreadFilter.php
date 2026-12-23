<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum UnreadFilter: string
{
    case All = 'all';
    case UnreadMessage = 'unread_message';
}
