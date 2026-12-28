<?php
declare(strict_types=1);

namespace SendbirdSDK\Headers\V3\Push\DeviceTokens\ByTokenType\ByToken;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Delete extends Headers
{
    #[Wire('api-token')]
    public string $apiToken;
}
