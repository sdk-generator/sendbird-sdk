<?php
declare(strict_types=1);

namespace SendbirdSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\Enums\V3\Users\ByUserId\Push\ByTokenType\ByToken\Delete\PathTokenType;

final class RemoveARegistrationOrDeviceTokenPath extends UriParams
{
    #[Required]
    public string $token;

    #[Required]
    public PathTokenType $token_type;

    #[Required]
    public string $user_id;
}
