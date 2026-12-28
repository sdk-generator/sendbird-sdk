<?php
declare(strict_types=1);

namespace SendbirdSDK\Headers\V3\GroupChannels\ByChannelUrl\Members\ByUserId;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Get extends Headers
{
    #[Wire('api-token')]
    public string $apiToken;
}
