<?php
declare(strict_types=1);

namespace SendbirdSDK\Query\V3\OpenChannels\ByChannelUrl;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $include_operators;
}
