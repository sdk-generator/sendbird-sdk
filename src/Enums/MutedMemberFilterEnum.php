<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Used by:
 * - V3.GroupChannels.ByChannelUrl.Members.Get.Query.Muted_member_filter
 */
enum MutedMemberFilterEnum: string
{
    case All = 'all';
    case Muted = 'muted';
    case Unmuted = 'unmuted';
}
