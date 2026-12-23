<?php
declare(strict_types=1);

namespace SendbirdSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class TokenTokenTypePath extends UriParams
{
    #[Required]
    public string $token;

    #[Required]
    public string $token_type;
}
