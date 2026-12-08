<?php

declare(strict_types=1);

namespace SendbirdSDK\Params\Query\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'include_parent_message_info' => 'include_parent_message_info',
            'include_poll_details' => 'include_poll_details',
            'include_reactions' => 'include_reactions',
            'include_thread_info' => 'include_thread_info',
            'with_sorted_meta_array' => 'with_sorted_meta_array',
        ],
    ];

    public ?bool $include_parent_message_info;
    public ?bool $include_poll_details;
    public ?bool $include_reactions;
    public ?bool $include_thread_info;
    public ?bool $with_sorted_meta_array;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $include_parent_message_info = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $include_poll_details = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $include_reactions = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $include_thread_info = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $with_sorted_meta_array = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($include_parent_message_info !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_parent_message_info = $include_parent_message_info;
        }
        if ($include_poll_details !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_poll_details = $include_poll_details;
        }
        if ($include_reactions !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_reactions = $include_reactions;
        }
        if ($include_thread_info !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_thread_info = $include_thread_info;
        }
        if ($with_sorted_meta_array !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->with_sorted_meta_array = $with_sorted_meta_array;
        }
        $this->validateLevel('request');
    }
}
