<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum State2: string
{
    case Invited = 'invited';
    case Joined = 'joined';
    case None = 'none';
}
