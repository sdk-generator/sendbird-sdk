<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Used by:
 * - V3.GroupChannels.ByChannelUrl.Members.Get.Query.Member_active_mode_filter
 */
enum MemberActiveModeFilterEnum: string
{
    case Activated = 'activated';
    case Deactivated = 'deactivated';
}
