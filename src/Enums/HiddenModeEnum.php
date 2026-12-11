<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Used by:
 * - V3.Users.ByUserId.MyGroupChannels.Get.Query.Hidden_mode
 */
enum HiddenModeEnum: string
{
    case All = 'all';
    case HiddenAllowAutoUnhide = 'hidden_allow_auto_unhide';
    case HiddenOnly = 'hidden_only';
    case HiddenPreventAutoUnhide = 'hidden_prevent_auto_unhide';
    case UnhiddenOnly = 'unhidden_only';
}
