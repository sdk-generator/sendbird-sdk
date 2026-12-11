<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Used by:
 * - V3.Users.ByUserId.Block.Get.Query.List
 */
enum ListEnum: string
{
    case BlockedByMe = 'blocked_by_me';
    case BlockingMe = 'blocking_me';
}
