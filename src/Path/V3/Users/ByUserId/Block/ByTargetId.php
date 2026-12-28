<?php
declare(strict_types=1);

namespace SendbirdSDK\Path\V3\Users\ByUserId\Block;

use \SDKRuntime\Request\UriParams;

final class ByTargetId extends UriParams
{
    public string $target_id;

    public string $user_id;
}
