<?php

declare(strict_types=1);

namespace SendbirdSDK\Params\Query\V3\ByChannelType\ByChannelUrl\Messages;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'message_id',
        'message_ts',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'custom_types' => 'custom_types',
            'include' => 'include_',
            'include_parent_message_info' => 'include_parent_message_info',
            'include_poll_details' => 'include_poll_details',
            'include_reactions' => 'include_reactions',
            'include_reply_type' => 'include_reply_type',
            'include_thread_info' => 'include_thread_info',
            'including_removed' => 'including_removed',
            'message_id' => 'message_id',
            'message_ts' => 'message_ts',
            'message_type' => 'message_type',
            'next_limit' => 'next_limit',
            'operator_filter' => 'operator_filter',
            'prev_limit' => 'prev_limit',
            'reverse' => 'reverse',
            'sender_id' => 'sender_id',
            'sender_ids' => 'sender_ids',
            'show_subchannel_messages_only' => 'show_subchannel_messages_only',
            'user_id' => 'user_id',
            'with_sorted_meta_array' => 'with_sorted_meta_array',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'include' => 'include_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'include_' => 'include',
    ];

    public ?string $custom_types;
    public ?bool $include_;
    public ?bool $include_parent_message_info;
    public ?bool $include_poll_details;
    public ?bool $include_reactions;
    public ?\SendbirdSDK\Enums\V3\ByChannelType\ByChannelUrl\Messages\Get\Query\ReplyTypeEnum $include_reply_type;
    public ?bool $include_thread_info;
    public ?bool $including_removed;
    public int $message_id;
    public int $message_ts;
    public ?\SendbirdSDK\Enums\V3\ByChannelType\ByChannelUrl\Messages\Get\Query\MessageTypeEnum $message_type;
    public ?int $next_limit;
    public ?\SendbirdSDK\Enums\V3\ByChannelType\ByChannelUrl\Messages\Get\Query\OperatorFilterEnum $operator_filter;
    public ?int $prev_limit;
    public ?bool $reverse;
    public ?string $sender_id;
    public ?string $sender_ids;
    public ?bool $show_subchannel_messages_only;
    public ?string $user_id;
    public ?bool $with_sorted_meta_array;

    public function __construct(int $message_id, int $message_ts, string|null|\SDKGenerator\Runtime\Omitted $custom_types = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $include_ = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $include_parent_message_info = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $include_poll_details = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $include_reactions = \SDKGenerator\Runtime\Omitted::Value, \SendbirdSDK\Enums\V3\ByChannelType\ByChannelUrl\Messages\Get\Query\ReplyTypeEnum|null|\SDKGenerator\Runtime\Omitted $include_reply_type = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $include_thread_info = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $including_removed = \SDKGenerator\Runtime\Omitted::Value, \SendbirdSDK\Enums\V3\ByChannelType\ByChannelUrl\Messages\Get\Query\MessageTypeEnum|null|\SDKGenerator\Runtime\Omitted $message_type = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $next_limit = \SDKGenerator\Runtime\Omitted::Value, \SendbirdSDK\Enums\V3\ByChannelType\ByChannelUrl\Messages\Get\Query\OperatorFilterEnum|null|\SDKGenerator\Runtime\Omitted $operator_filter = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $prev_limit = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $reverse = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sender_id = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sender_ids = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $show_subchannel_messages_only = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $user_id = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $with_sorted_meta_array = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($custom_types !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->custom_types = $custom_types;
        }
        if ($include_ !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_ = $include_;
        }
        if ($include_parent_message_info !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_parent_message_info = $include_parent_message_info;
        }
        if ($include_poll_details !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_poll_details = $include_poll_details;
        }
        if ($include_reactions !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_reactions = $include_reactions;
        }
        if ($include_reply_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_reply_type = $include_reply_type;
        }
        if ($include_thread_info !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_thread_info = $include_thread_info;
        }
        if ($including_removed !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->including_removed = $including_removed;
        }
        $this->message_id = $message_id;
        $this->message_ts = $message_ts;
        if ($message_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->message_type = $message_type;
        }
        if ($next_limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->next_limit = $next_limit;
        }
        if ($operator_filter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->operator_filter = $operator_filter;
        }
        if ($prev_limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->prev_limit = $prev_limit;
        }
        if ($reverse !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->reverse = $reverse;
        }
        if ($sender_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sender_id = $sender_id;
        }
        if ($sender_ids !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sender_ids = $sender_ids;
        }
        if ($show_subchannel_messages_only !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->show_subchannel_messages_only = $show_subchannel_messages_only;
        }
        if ($user_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->user_id = $user_id;
        }
        if ($with_sorted_meta_array !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->with_sorted_meta_array = $with_sorted_meta_array;
        }
        $this->validateLevel('request');
    }
}
