<?php
declare(strict_types=1);

namespace SendbirdSDK\Headers\V3\GroupChannels\ByChannelUrl\Messages\MarkAsRead;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Put extends Headers
{
    #[Wire('api-token')]
    public string $apiToken;
}
