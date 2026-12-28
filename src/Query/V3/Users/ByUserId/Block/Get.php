<?php
declare(strict_types=1);

namespace SendbirdSDK\Query\V3\Users\ByUserId\Block;

use \SDKRuntime\Request\QueryParams;
use \SendbirdSDK\Enums\V3\Users\ByUserId\Block\Get\QueryListModel;

final class Get extends QueryParams
{
    public int $limit;

    public QueryListModel $list;

    public string $metadatakey;

    public string $metadatavalues_in;

    public string $token;

    public string $user_ids;
}
