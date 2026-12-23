<?php
declare(strict_types=1);

namespace SendbirdSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class RemoveExtraDataFromAMessageQuery extends QueryParams
{
    public string $keys;
}
