<?php
declare(strict_types=1);

namespace SendbirdSDK\Query\V3\GroupChannels\ByChannelUrl\Members;

use \SDKRuntime\Request\QueryParams;
use \SendbirdSDK\Enums\{QueryMemberStateFilter, QueryOperatorFilter};
use \SendbirdSDK\Enums\V3\GroupChannels\ByChannelUrl\Members\Get\{
    QueryMemberActiveModeFilter, QueryMutedMemberFilter, QueryOrder
};

final class Get extends QueryParams
{
    public bool $include_push_preference;

    public int $limit;

    public QueryMemberActiveModeFilter $member_active_mode_filter;

    public QueryMemberStateFilter $member_state_filter;

    public QueryMutedMemberFilter $muted_member_filter;

    public string $nickname_startswith;

    public QueryOperatorFilter $operator_filter;

    public QueryOrder $order;

    public bool $show_delivery_receipt;

    public bool $show_member_is_muted;

    public bool $show_read_receipt;

    public string $token;

    public string $user_id;
}
