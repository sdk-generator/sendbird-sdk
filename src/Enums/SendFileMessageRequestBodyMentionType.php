<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum SendFileMessageRequestBodyMentionType: string
{
    case Channel = 'channel';
    case Users = 'users';
}
