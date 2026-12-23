<?php
declare(strict_types=1);

namespace SendbirdSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\Enums\ChannelType;

final class ChannelTypeChannelUrlMessageIdPath extends UriParams
{
    #[Required]
    public ChannelType $channel_type;

    #[Required]
    public string $channel_url;

    #[Required]
    public int $message_id;
}
