<?php
declare(strict_types=1);

namespace SendbirdSDK\Headers;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class ApiTokenHeadersc9f3cd59 extends Headers
{
    #[Wire('api-token'), Required]
    public string $apiToken;
}
