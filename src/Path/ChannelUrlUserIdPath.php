<?php
declare(strict_types=1);

namespace SendbirdSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ChannelUrlUserIdPath extends UriParams
{
    #[Required]
    public string $channel_url;

    #[Required]
    public string $user_id;
}
