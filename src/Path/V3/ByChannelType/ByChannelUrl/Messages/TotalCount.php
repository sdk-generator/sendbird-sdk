<?php
declare(strict_types=1);

namespace SendbirdSDK\Path\V3\ByChannelType\ByChannelUrl\Messages;

use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\Enums\V3\ByChannelType\ByChannelUrl\Messages\TotalCount\PathChannelType;

final class TotalCount extends UriParams
{
    public PathChannelType $channel_type;

    public string $channel_url;
}
