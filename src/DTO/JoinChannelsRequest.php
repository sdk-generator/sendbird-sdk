<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;

final class JoinChannelsRequest extends DTO
{
    #[Required]
    public Strings $channel_urls;
}
