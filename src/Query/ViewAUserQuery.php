<?php
declare(strict_types=1);

namespace SendbirdSDK\Query;

use \SDKRuntime\Request\QueryParams;
use \SendbirdSDK\Enums\SuperMode;

final class ViewAUserQuery extends QueryParams
{
    public string $custom_types;

    public bool $include_unread_count;

    public SuperMode $super_mode;
}
