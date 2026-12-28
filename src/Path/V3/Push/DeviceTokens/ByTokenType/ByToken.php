<?php
declare(strict_types=1);

namespace SendbirdSDK\Path\V3\Push\DeviceTokens\ByTokenType;

use \SDKRuntime\Request\UriParams;

final class ByToken extends UriParams
{
    public string $token;

    public string $token_type;
}
