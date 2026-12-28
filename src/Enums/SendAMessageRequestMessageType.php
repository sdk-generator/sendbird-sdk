<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum SendAMessageRequestMessageType: string
{
    case ADMM = 'ADMM';
    case FILE = 'FILE';
    case MESG = 'MESG';
}
