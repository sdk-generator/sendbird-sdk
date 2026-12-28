<?php
declare(strict_types=1);

namespace SendbirdSDK\Query\V3\Users\ByUserId\UnreadChannelCount;

use \SDKRuntime\Request\QueryParams;
use \SendbirdSDK\Enums\QuerySuperMode;

final class Get extends QueryParams
{
    public string $custom_types;

    public QuerySuperMode $super_mode;
}
