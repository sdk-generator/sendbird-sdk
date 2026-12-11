<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Specifies the name of a template used for notifications. Acceptable values are default and alternative. (Default: default)
 *
 * Used by:
 * - chooseAPushNotificationContentTemplate_request.Name
 */
enum NameEnum: string
{
    case Alternative = 'alternative';
    case Default_ = 'default';
}
