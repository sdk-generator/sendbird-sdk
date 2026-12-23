<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums\V3\Users\ByUserId\Push\ByTokenType\Post;

enum PathTokenType: string
{
    case Apns = 'apns';
    case Gcm = 'gcm';
    case Huawei = 'huawei';
}
