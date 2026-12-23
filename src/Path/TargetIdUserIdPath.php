<?php
declare(strict_types=1);

namespace SendbirdSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class TargetIdUserIdPath extends UriParams
{
    #[Required]
    public string $target_id;

    #[Required]
    public string $user_id;
}
