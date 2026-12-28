<?php
declare(strict_types=1);

namespace SendbirdSDK\Headers\V3\Users\ByUserId\PushPreference;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Delete extends Headers
{
    #[Wire('api-token')]
    public string $apiToken;
}
