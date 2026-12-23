<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum CheckIfMemberResponseState: string
{
    case Invited = 'invited';
    case Joined = 'joined';
    case None = 'none';
}
