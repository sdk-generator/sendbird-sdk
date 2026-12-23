<?php
declare(strict_types=1);

namespace SendbirdSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class KeyUserIdPath extends UriParams
{
    #[Required]
    public string $key;

    #[Required]
    public string $user_id;
}
