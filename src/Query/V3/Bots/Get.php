<?php
declare(strict_types=1);

namespace SendbirdSDK\Query\V3\Bots;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $limit;

    public string $token;
}
