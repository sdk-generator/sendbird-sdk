<?php
declare(strict_types=1);

namespace SendbirdSDK\Query\V3\ByChannelType\ByChannelUrl\Metadata;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $key;

    public string $keys;
}
