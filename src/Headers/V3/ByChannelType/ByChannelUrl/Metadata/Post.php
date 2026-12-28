<?php
declare(strict_types=1);

namespace SendbirdSDK\Headers\V3\ByChannelType\ByChannelUrl\Metadata;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Post extends Headers
{
    #[Wire('api-token')]
    public string $apiToken;
}
