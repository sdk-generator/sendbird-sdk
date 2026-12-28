<?php
declare(strict_types=1);

namespace SendbirdSDK\Query\V3\Applications\Mau;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $date;
}
