<?php
declare(strict_types=1);

namespace SendbirdSDK\Headers\V3\Users\ByUserId\MyGroupChannels;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class Get extends Headers
{
    #[Wire('api-token'), Required]
    public string $apiToken;
}
