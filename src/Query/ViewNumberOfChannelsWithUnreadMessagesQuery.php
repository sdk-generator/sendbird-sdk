<?php
declare(strict_types=1);

namespace SendbirdSDK\Query;

use \SDKRuntime\Request\QueryParams;
use \SendbirdSDK\Enums\SuperMode;

final class ViewNumberOfChannelsWithUnreadMessagesQuery extends QueryParams
{
    public string $custom_types;

    public SuperMode $super_mode;
}
