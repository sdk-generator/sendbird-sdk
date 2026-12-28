<?php
declare(strict_types=1);

namespace SendbirdSDK\Path\V3\Users\ByUserId\Metadata;

use \SDKRuntime\Request\UriParams;

final class ByKey extends UriParams
{
    public string $key;

    public string $user_id;
}
