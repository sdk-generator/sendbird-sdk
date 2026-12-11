<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Used by:
 * - SendbirdGroupChannel.Member_state
 * - checkIfMemberResponse.State
 * - getAGroupChannelResponse.Member_state
 * - inviteAsMembersResponse.Member_state
 */
enum MemberStateEnum: string
{
    case Invited = 'invited';
    case Joined = 'joined';
    case None = 'none';
}
