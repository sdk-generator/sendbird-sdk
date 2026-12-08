<?php

declare(strict_types=1);

namespace SendbirdSDK\Params\Query\V3\Users\ByUserId\MyGroupChannels;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'channel_urls' => 'channel_urls',
            'created_after' => 'created_after',
            'created_before' => 'created_before',
            'custom_type_startswith' => 'custom_type_startswith',
            'custom_types' => 'custom_types',
            'distinct_mode' => 'distinct_mode',
            'hidden_mode' => 'hidden_mode',
            'include_sorted_metaarray_in_last_message' => 'include_sorted_metaarray_in_last_message',
            'limit' => 'limit',
            'member_state_filter' => 'member_state_filter',
            'members_exactly_in' => 'members_exactly_in',
            'members_include_in' => 'members_include_in',
            'members_nickname' => 'members_nickname',
            'members_nickname_contains' => 'members_nickname_contains',
            'members_nickname_startswith' => 'members_nickname_startswith',
            'metacounter_key' => 'metacounter_key',
            'metacounter_value_gt' => 'metacounter_value_gt',
            'metacounter_value_gte' => 'metacounter_value_gte',
            'metacounter_value_lt' => 'metacounter_value_lt',
            'metacounter_value_lte' => 'metacounter_value_lte',
            'metacounter_values' => 'metacounter_values',
            'metadata_key' => 'metadata_key',
            'metadata_order_key' => 'metadata_order_key',
            'metadata_value_startswith' => 'metadata_value_startswith',
            'metadata_values' => 'metadata_values',
            'name' => 'name',
            'name_contains' => 'name_contains',
            'name_startswith' => 'name_startswith',
            'order' => 'order',
            'public_mode' => 'public_mode',
            'query_type' => 'query_type',
            'search_fields' => 'search_fields',
            'search_query' => 'search_query',
            'show_delivery_receipt' => 'show_delivery_receipt',
            'show_empty' => 'show_empty',
            'show_frozen' => 'show_frozen',
            'show_member' => 'show_member',
            'show_metadata' => 'show_metadata',
            'show_read_receipt' => 'show_read_receipt',
            'super_mode' => 'super_mode',
            'token' => 'token',
            'unread_filter' => 'unread_filter',
        ],
    ];

    public ?string $channel_urls;
    public ?int $created_after;
    public ?int $created_before;
    public ?string $custom_type_startswith;
    public ?string $custom_types;
    public ?\SendbirdSDK\Enums\V3\Users\ByUserId\MyGroupChannels\Get\Query\DistinctModeEnum $distinct_mode;
    public ?\SendbirdSDK\Enums\V3\Users\ByUserId\MyGroupChannels\Get\Query\HiddenModeEnum $hidden_mode;
    public ?bool $include_sorted_metaarray_in_last_message;
    public ?int $limit;
    public ?\SendbirdSDK\Enums\V3\Users\ByUserId\MyGroupChannels\Get\Query\StateFilterEnum $member_state_filter;
    public ?string $members_exactly_in;
    public ?string $members_include_in;
    public ?string $members_nickname;
    public ?string $members_nickname_contains;
    public ?string $members_nickname_startswith;
    public ?string $metacounter_key;
    public ?string $metacounter_value_gt;
    public ?string $metacounter_value_gte;
    public ?string $metacounter_value_lt;
    public ?string $metacounter_value_lte;
    public ?string $metacounter_values;
    public ?string $metadata_key;
    public ?string $metadata_order_key;
    public ?string $metadata_value_startswith;
    public ?string $metadata_values;
    public ?string $name;
    public ?string $name_contains;
    public ?string $name_startswith;
    public ?\SendbirdSDK\Enums\V3\Users\ByUserId\MyGroupChannels\Get\Query\QueryOrderEnum $order;
    public ?\SendbirdSDK\Enums\V3\Users\ByUserId\MyGroupChannels\Get\Query\PublicModeEnum $public_mode;
    public ?string $query_type;
    public ?string $search_fields;
    public ?string $search_query;
    public ?bool $show_delivery_receipt;
    public ?bool $show_empty;
    public ?bool $show_frozen;
    public ?bool $show_member;
    public ?bool $show_metadata;
    public ?bool $show_read_receipt;
    public ?\SendbirdSDK\Enums\V3\Users\ByUserId\MyGroupChannels\Get\Query\SuperModeEnum $super_mode;
    public ?string $token;
    public ?\SendbirdSDK\Enums\V3\Users\ByUserId\MyGroupChannels\Get\Query\UnreadFilterEnum $unread_filter;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $channel_urls = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $created_after = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $created_before = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $custom_type_startswith = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $custom_types = \SDKGenerator\Runtime\Omitted::Value, \SendbirdSDK\Enums\V3\Users\ByUserId\MyGroupChannels\Get\Query\DistinctModeEnum|null|\SDKGenerator\Runtime\Omitted $distinct_mode = \SDKGenerator\Runtime\Omitted::Value, \SendbirdSDK\Enums\V3\Users\ByUserId\MyGroupChannels\Get\Query\HiddenModeEnum|null|\SDKGenerator\Runtime\Omitted $hidden_mode = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $include_sorted_metaarray_in_last_message = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, \SendbirdSDK\Enums\V3\Users\ByUserId\MyGroupChannels\Get\Query\StateFilterEnum|null|\SDKGenerator\Runtime\Omitted $member_state_filter = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $members_exactly_in = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $members_include_in = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $members_nickname = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $members_nickname_contains = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $members_nickname_startswith = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $metacounter_key = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $metacounter_value_gt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $metacounter_value_gte = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $metacounter_value_lt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $metacounter_value_lte = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $metacounter_values = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $metadata_key = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $metadata_order_key = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $metadata_value_startswith = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $metadata_values = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $name = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $name_contains = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $name_startswith = \SDKGenerator\Runtime\Omitted::Value, \SendbirdSDK\Enums\V3\Users\ByUserId\MyGroupChannels\Get\Query\QueryOrderEnum|null|\SDKGenerator\Runtime\Omitted $order = \SDKGenerator\Runtime\Omitted::Value, \SendbirdSDK\Enums\V3\Users\ByUserId\MyGroupChannels\Get\Query\PublicModeEnum|null|\SDKGenerator\Runtime\Omitted $public_mode = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $query_type = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $search_fields = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $search_query = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $show_delivery_receipt = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $show_empty = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $show_frozen = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $show_member = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $show_metadata = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $show_read_receipt = \SDKGenerator\Runtime\Omitted::Value, \SendbirdSDK\Enums\V3\Users\ByUserId\MyGroupChannels\Get\Query\SuperModeEnum|null|\SDKGenerator\Runtime\Omitted $super_mode = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $token = \SDKGenerator\Runtime\Omitted::Value, \SendbirdSDK\Enums\V3\Users\ByUserId\MyGroupChannels\Get\Query\UnreadFilterEnum|null|\SDKGenerator\Runtime\Omitted $unread_filter = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($channel_urls !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->channel_urls = $channel_urls;
        }
        if ($created_after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created_after = $created_after;
        }
        if ($created_before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created_before = $created_before;
        }
        if ($custom_type_startswith !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->custom_type_startswith = $custom_type_startswith;
        }
        if ($custom_types !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->custom_types = $custom_types;
        }
        if ($distinct_mode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->distinct_mode = $distinct_mode;
        }
        if ($hidden_mode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->hidden_mode = $hidden_mode;
        }
        if ($include_sorted_metaarray_in_last_message !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_sorted_metaarray_in_last_message = $include_sorted_metaarray_in_last_message;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($member_state_filter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->member_state_filter = $member_state_filter;
        }
        if ($members_exactly_in !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->members_exactly_in = $members_exactly_in;
        }
        if ($members_include_in !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->members_include_in = $members_include_in;
        }
        if ($members_nickname !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->members_nickname = $members_nickname;
        }
        if ($members_nickname_contains !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->members_nickname_contains = $members_nickname_contains;
        }
        if ($members_nickname_startswith !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->members_nickname_startswith = $members_nickname_startswith;
        }
        if ($metacounter_key !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->metacounter_key = $metacounter_key;
        }
        if ($metacounter_value_gt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->metacounter_value_gt = $metacounter_value_gt;
        }
        if ($metacounter_value_gte !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->metacounter_value_gte = $metacounter_value_gte;
        }
        if ($metacounter_value_lt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->metacounter_value_lt = $metacounter_value_lt;
        }
        if ($metacounter_value_lte !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->metacounter_value_lte = $metacounter_value_lte;
        }
        if ($metacounter_values !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->metacounter_values = $metacounter_values;
        }
        if ($metadata_key !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->metadata_key = $metadata_key;
        }
        if ($metadata_order_key !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->metadata_order_key = $metadata_order_key;
        }
        if ($metadata_value_startswith !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->metadata_value_startswith = $metadata_value_startswith;
        }
        if ($metadata_values !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->metadata_values = $metadata_values;
        }
        if ($name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name = $name;
        }
        if ($name_contains !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name_contains = $name_contains;
        }
        if ($name_startswith !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name_startswith = $name_startswith;
        }
        if ($order !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->order = $order;
        }
        if ($public_mode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->public_mode = $public_mode;
        }
        if ($query_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->query_type = $query_type;
        }
        if ($search_fields !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->search_fields = $search_fields;
        }
        if ($search_query !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->search_query = $search_query;
        }
        if ($show_delivery_receipt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->show_delivery_receipt = $show_delivery_receipt;
        }
        if ($show_empty !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->show_empty = $show_empty;
        }
        if ($show_frozen !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->show_frozen = $show_frozen;
        }
        if ($show_member !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->show_member = $show_member;
        }
        if ($show_metadata !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->show_metadata = $show_metadata;
        }
        if ($show_read_receipt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->show_read_receipt = $show_read_receipt;
        }
        if ($super_mode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->super_mode = $super_mode;
        }
        if ($token !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->token = $token;
        }
        if ($unread_filter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->unread_filter = $unread_filter;
        }
        $this->validateLevel('request');
    }
}
