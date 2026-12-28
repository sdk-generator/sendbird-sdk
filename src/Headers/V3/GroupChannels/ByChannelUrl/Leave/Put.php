<?php
declare(strict_types=1);

namespace SendbirdSDK\Headers\V3\GroupChannels\ByChannelUrl\Leave;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Put extends Headers
{
    #[Wire('Api-Token')]
    public string $ApiToken;
}
