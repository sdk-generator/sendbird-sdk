<?php
declare(strict_types=1);

namespace SendbirdSDK\Query;

use \SDKRuntime\Request\QueryParams;
use \SendbirdSDK\Enums\V3\Users\ByUserId\Block\Get\QueryListModel;

final class ListBlockedUsersQuery extends QueryParams
{
    public int $limit;

    public QueryListModel $list;

    public string $metadatakey;

    public string $metadatavalues_in;

    public string $token;

    public string $user_ids;
}
