<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Used by:
 * - V3.GroupChannels.ByChannelUrl.Get.Query.Member_active_mode
 * - V3.Users.Get.Query.Active_mode
 */
enum MemberActiveModeEnum: string
{
    case Activated = 'activated';
    case All = 'all';
    case Deactivated = 'deactivated';
}
