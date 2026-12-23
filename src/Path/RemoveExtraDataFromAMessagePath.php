<?php
declare(strict_types=1);

namespace SendbirdSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\Enums\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray\Delete\PathChannelType;

final class RemoveExtraDataFromAMessagePath extends UriParams
{
    #[Required]
    public PathChannelType $channel_type;

    #[Required]
    public string $channel_url;

    #[Required]
    public int $message_id;
}
