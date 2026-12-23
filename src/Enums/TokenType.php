<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum TokenType: string
{
    case Apns = 'apns';
    case Gcm = 'gcm';
    case Huawei = 'huawei';
}
