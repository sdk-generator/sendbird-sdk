<?php
declare(strict_types=1);

namespace SendbirdSDK\Query;

use \SDKRuntime\Request\QueryParams;
use \SendbirdSDK\Enums\V3\Users\Get\QueryActiveMode;

final class ListUsersQuery extends QueryParams
{
    public QueryActiveMode $active_mode;

    public int $limit;

    public string $metadatakey;

    public string $metadatavalues_in;

    public string $nickname;

    public string $nickname_startswith;

    public bool $show_bot;

    public string $token;

    public string $user_ids;
}
