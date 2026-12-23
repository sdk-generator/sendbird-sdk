<?php
declare(strict_types=1);

namespace SendbirdSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class DateQuery extends QueryParams
{
    public string $date;
}
