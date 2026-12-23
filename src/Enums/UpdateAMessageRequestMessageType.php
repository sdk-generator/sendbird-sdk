<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum UpdateAMessageRequestMessageType: string
{
    case ADMM = 'ADMM';
    case FILE = 'FILE';
    case MESG = 'MESG';
}
