<?php
declare(strict_types=1);

namespace SendbirdSDK\Path\V3\Users\ByUserId\Push\ByTokenType;

use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\Enums\V3\Users\ByUserId\Push\ByTokenType\ByToken\PathTokenType;

final class ByToken extends UriParams
{
    public string $token;

    public PathTokenType $token_type;

    public string $user_id;
}
