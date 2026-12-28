<?php
declare(strict_types=1);

namespace SendbirdSDK\Path\V3\ByChannelType\ByChannelUrl\Messages;

use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\Enums\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\PathChannelType;

final class ByMessageId extends UriParams
{
    public PathChannelType $channel_type;

    public string $channel_url;

    public int $message_id;
}
