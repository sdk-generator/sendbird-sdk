<?php
declare(strict_types=1);

namespace SendbirdSDK\Headers\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Delete extends Headers
{
    #[Wire('api-token')]
    public string $apiToken;
}
