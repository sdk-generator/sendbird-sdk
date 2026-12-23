<?php
declare(strict_types=1);

namespace SendbirdSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ViewNumberOfUnreadMessagesQuery extends QueryParams
{
    public string $custom_types;

    public string $super_mode;
}
