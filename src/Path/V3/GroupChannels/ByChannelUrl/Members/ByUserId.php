<?php
declare(strict_types=1);

namespace SendbirdSDK\Path\V3\GroupChannels\ByChannelUrl\Members;

use \SDKRuntime\Request\UriParams;

final class ByUserId extends UriParams
{
    public string $channel_url;

    public string $user_id;
}
