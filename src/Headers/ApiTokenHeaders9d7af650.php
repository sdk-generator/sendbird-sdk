<?php
declare(strict_types=1);

namespace SendbirdSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class ApiTokenHeaders9d7af650 extends Headers
{
    #[Wire('api-token')]
    public string $apiToken;
}
