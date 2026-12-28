<?php
declare(strict_types=1);

namespace SendbirdSDK\Path\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId;

use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\Enums\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray\PathChannelType;

final class SortedMetaarray extends UriParams
{
    public PathChannelType $channel_type;

    public string $channel_url;

    public int $message_id;
}
