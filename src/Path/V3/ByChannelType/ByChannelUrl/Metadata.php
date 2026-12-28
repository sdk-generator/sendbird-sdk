<?php
declare(strict_types=1);

namespace SendbirdSDK\Path\V3\ByChannelType\ByChannelUrl;

use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\Enums\V3\ByChannelType\ByChannelUrl\Metadata\PathChannelType;

final class Metadata extends UriParams
{
    public PathChannelType $channel_type;

    public string $channel_url;
}
