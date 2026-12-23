<?php
declare(strict_types=1);

namespace SendbirdSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetAnOpenChannelQuery extends QueryParams
{
    public bool $include_operators;
}
