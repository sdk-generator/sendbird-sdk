<?php
declare(strict_types=1);

namespace SendbirdSDK\Headers\V3\Users\ByUserId\CountPreference\ByChannelUrl;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Get extends Headers
{
    #[Wire('api-token')]
    public string $apiToken;
}
