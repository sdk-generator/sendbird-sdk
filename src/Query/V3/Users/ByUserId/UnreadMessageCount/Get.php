<?php
declare(strict_types=1);

namespace SendbirdSDK\Query\V3\Users\ByUserId\UnreadMessageCount;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $custom_types;

    public string $super_mode;
}
