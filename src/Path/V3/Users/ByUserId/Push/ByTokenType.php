<?php
declare(strict_types=1);

namespace SendbirdSDK\Path\V3\Users\ByUserId\Push;

use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\Enums\V3\Users\ByUserId\Push\ByTokenType\PathTokenType;

final class ByTokenType extends UriParams
{
    public PathTokenType $token_type;

    public string $user_id;
}
