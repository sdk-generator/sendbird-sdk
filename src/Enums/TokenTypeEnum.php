<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Used by:
 * - V3.Users.ByUserId.Push.ByTokenType.Get.Path.Token_type
 * - V3.Users.ByUserId.Push.ByTokenType.ByToken.Delete.Path.Token_type
 */
enum TokenTypeEnum: string
{
    case Apns = 'apns';
    case Gcm = 'gcm';
    case Huawei = 'huawei';
}
