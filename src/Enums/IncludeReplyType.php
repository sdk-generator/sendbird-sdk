<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum IncludeReplyType: string
{
    case ALL = 'ALL';
    case NONE = 'NONE';
    case ONLYREPLYTOCHANNEL = 'ONLY_REPLY_TO_CHANNEL';
}
