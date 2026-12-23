<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum SendbirdGroupChannelMemberState: string
{
    case Invited = 'invited';
    case Joined = 'joined';
    case None = 'none';
}
