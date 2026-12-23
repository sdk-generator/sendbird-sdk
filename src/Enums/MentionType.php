<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum MentionType: string
{
    case Channel = 'channel';
    case Users = 'users';
}
