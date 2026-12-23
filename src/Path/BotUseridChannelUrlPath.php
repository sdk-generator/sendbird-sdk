<?php
declare(strict_types=1);

namespace SendbirdSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class BotUseridChannelUrlPath extends UriParams
{
    #[Required]
    public string $bot_userid;

    #[Required]
    public string $channel_url;
}
