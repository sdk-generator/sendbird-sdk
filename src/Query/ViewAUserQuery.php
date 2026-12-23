<?php
declare(strict_types=1);

namespace SendbirdSDK\Query;

use \SDKRuntime\Request\QueryParams;
use \SendbirdSDK\Enums\V3\Users\ByUserId\Get\QuerySuperMode;

final class ViewAUserQuery extends QueryParams
{
    public string $custom_types;

    public bool $include_unread_count;

    public QuerySuperMode $super_mode;
}
