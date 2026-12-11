<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Used by:
 * - SendbirdMember.State
 * - SendbirdUser.State
 */
enum StateEnum: string
{
    case Empty_ = '';
    case Invited = 'invited';
    case Joined = 'joined';
}
