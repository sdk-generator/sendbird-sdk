<?php
declare(strict_types=1);

namespace SendbirdSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class ApiTokenHeadersfccd836a extends Headers
{
    #[Wire('Api-Token')]
    public string $ApiToken;
}
