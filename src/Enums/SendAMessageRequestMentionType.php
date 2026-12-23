<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum SendAMessageRequestMentionType: string
{
    case Channel = 'channel';
    case Users = 'users';
}
