<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum SendAdminMessageRequestBodyMentionType: string
{
    case Channel = 'channel';
    case Users = 'users';
}
