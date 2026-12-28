<?php
declare(strict_types=1);

namespace SendbirdSDK\Query\V3\Users\ByUserId\UnreadChannelCount;

use \SDKRuntime\Request\QueryParams;
use \SendbirdSDK\Enums\V3\Users\ByUserId\UnreadChannelCount\Get\QuerySuperMode;

final class Get extends QueryParams
{
    public string $custom_types;

    public QuerySuperMode $super_mode;
}
