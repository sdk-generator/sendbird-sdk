<?php
declare(strict_types=1);

namespace SendbirdSDK\Query\V3\Applications\Dau;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $date;
}
