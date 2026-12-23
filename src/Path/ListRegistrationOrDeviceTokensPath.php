<?php
declare(strict_types=1);

namespace SendbirdSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\Enums\V3\Users\ByUserId\Push\ByTokenType\Get\PathTokenType;

final class ListRegistrationOrDeviceTokensPath extends UriParams
{
    #[Required]
    public PathTokenType $token_type;

    #[Required]
    public string $user_id;
}
