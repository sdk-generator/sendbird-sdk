<?php
declare(strict_types=1);

namespace SendbirdSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class LimitTokenQuery extends QueryParams
{
    public int $limit;

    public string $token;
}
