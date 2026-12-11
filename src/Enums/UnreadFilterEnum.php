<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Used by:
 * - V3.Users.ByUserId.MyGroupChannels.Get.Query.Unread_filter
 */
enum UnreadFilterEnum: string
{
    case All = 'all';
    case UnreadMessage = 'unread_message';
}
