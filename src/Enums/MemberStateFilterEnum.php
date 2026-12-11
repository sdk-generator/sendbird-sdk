<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Used by:
 * - V3.GroupChannels.ByChannelUrl.Members.Get.Query.Member_state_filter
 * - V3.Users.ByUserId.MyGroupChannels.Get.Query.Member_state_filter
 */
enum MemberStateFilterEnum: string
{
    case All = 'all';
    case InvitedByFriend = 'invited_by_friend';
    case InvitedByNonFriend = 'invited_by_non_friend';
    case InvitedOnly = 'invited_only';
    case JoinedOnly = 'joined_only';
}
