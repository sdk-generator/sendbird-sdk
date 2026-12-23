<?php
declare(strict_types=1);

namespace SendbirdSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\Enums\V3\ByChannelType\ByChannelUrl\Messages\Post\PathChannelType;

final class SendAMessagePath extends UriParams
{
    #[Required]
    public PathChannelType $channel_type;

    #[Required]
    public string $channel_url;
}
