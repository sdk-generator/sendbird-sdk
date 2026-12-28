<?php
declare(strict_types=1);

namespace SendbirdSDK\Path\V3\Bots\ByBotUserid\Channels;

use \SDKRuntime\Request\UriParams;

final class ByChannelUrl extends UriParams
{
    public string $bot_userid;

    public string $channel_url;
}
