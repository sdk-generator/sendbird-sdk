<?php
declare(strict_types=1);

namespace SendbirdSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\Enums\TokenType;

final class TokenTokenTypeUserIdPath extends UriParams
{
    #[Required]
    public string $token;

    #[Required]
    public TokenType $token_type;

    #[Required]
    public string $user_id;
}
