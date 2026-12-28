<?php
declare(strict_types=1);

namespace SendbirdSDK\Query\V3\Users\ByUserId\MyGroupChannels;

use \SDKRuntime\Request\QueryParams;
use \SendbirdSDK\Enums\{QueryDistinctMode, QueryMemberStateFilter, QueryOrder, QueryPublicMode, QuerySuperMode};
use \SendbirdSDK\Enums\V3\Users\ByUserId\MyGroupChannels\Get\{QueryHiddenMode, QueryUnreadFilter};

final class Get extends QueryParams
{
    public string $channel_urls;

    public int $created_after;

    public int $created_before;

    public string $custom_type_startswith;

    public string $custom_types;

    public QueryDistinctMode $distinct_mode;

    public QueryHiddenMode $hidden_mode;

    public bool $include_sorted_metaarray_in_last_message;

    public int $limit;

    public QueryMemberStateFilter $member_state_filter;

    public string $members_exactly_in;

    public string $members_include_in;

    public string $members_nickname;

    public string $members_nickname_contains;

    public string $members_nickname_startswith;

    public string $metacounter_key;

    public string $metacounter_value_gt;

    public string $metacounter_value_gte;

    public string $metacounter_value_lt;

    public string $metacounter_value_lte;

    public string $metacounter_values;

    public string $metadata_key;

    public string $metadata_order_key;

    public string $metadata_value_startswith;

    public string $metadata_values;

    public string $name;

    public string $name_contains;

    public string $name_startswith;

    public QueryOrder $order;

    public QueryPublicMode $public_mode;

    public string $query_type;

    public string $search_fields;

    public string $search_query;

    public bool $show_delivery_receipt;

    public bool $show_empty;

    public bool $show_frozen;

    public bool $show_member;

    public bool $show_metadata;

    public bool $show_read_receipt;

    public QuerySuperMode $super_mode;

    public string $token;

    public QueryUnreadFilter $unread_filter;
}
