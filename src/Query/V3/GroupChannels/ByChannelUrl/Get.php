<?php
declare(strict_types=1);

namespace SendbirdSDK\Query\V3\GroupChannels\ByChannelUrl;

use \SDKRuntime\Request\QueryParams;
use \SendbirdSDK\Enums\V3\GroupChannels\ByChannelUrl\Get\QueryMemberActiveMode;

final class Get extends QueryParams
{
    public QueryMemberActiveMode $member_active_mode;

    public bool $show_delivery_receipt;

    public bool $show_member;

    public bool $show_read_receipt;

    public string $user_id;
}
