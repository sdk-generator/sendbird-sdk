<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Used by:
 * - SendbirdBasicUserInfo.Role
 * - SendbirdGroupChannel.My_role
 * - SendbirdMember.Role
 * - getAGroupChannelResponse.My_role
 * - inviteAsMembersResponse.My_role
 */
enum RoleEnum: string
{
    case Empty_ = '';
    case None = 'none';
    case Operator = 'operator';
}
