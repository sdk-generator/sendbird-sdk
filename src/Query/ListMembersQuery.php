<?php
declare(strict_types=1);

namespace SendbirdSDK\Query;

use \SDKRuntime\Request\QueryParams;
use \SendbirdSDK\Enums\{MemberActiveModeFilter, MemberStateFilter, MutedMemberFilter, OperatorFilter, Order2};

final class ListMembersQuery extends QueryParams
{
    public bool $include_push_preference;

    public int $limit;

    public MemberActiveModeFilter $member_active_mode_filter;

    public MemberStateFilter $member_state_filter;

    public MutedMemberFilter $muted_member_filter;

    public string $nickname_startswith;

    public OperatorFilter $operator_filter;

    public Order2 $order;

    public bool $show_delivery_receipt;

    public bool $show_member_is_muted;

    public bool $show_read_receipt;

    public string $token;

    public string $user_id;
}
