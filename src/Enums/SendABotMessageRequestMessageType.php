<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum SendABotMessageRequestMessageType: string
{
    case FILE = 'FILE';
    case MESG = 'MESG';
}
