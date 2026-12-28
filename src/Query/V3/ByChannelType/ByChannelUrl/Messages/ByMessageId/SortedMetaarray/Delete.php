<?php
declare(strict_types=1);

namespace SendbirdSDK\Query\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray;

use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    public string $keys;
}
