<?php
declare(strict_types=1);

namespace SendbirdSDK\Headers\V3\Bots\ByBotUserid\Channels\ByChannelUrl;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Delete extends Headers
{
    #[Wire('api-token')]
    public string $apiToken;
}
