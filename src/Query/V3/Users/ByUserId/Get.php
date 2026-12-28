<?php
declare(strict_types=1);

namespace SendbirdSDK\Query\V3\Users\ByUserId;

use \SDKRuntime\Request\QueryParams;
use \SendbirdSDK\Enums\V3\Users\ByUserId\Get\QuerySuperMode;

final class Get extends QueryParams
{
    public string $custom_types;

    public bool $include_unread_count;

    public QuerySuperMode $super_mode;
}
