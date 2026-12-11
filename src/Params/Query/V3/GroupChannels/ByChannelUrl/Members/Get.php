<?php

declare(strict_types=1);

namespace SendbirdSDK\Params\Query\V3\GroupChannels\ByChannelUrl\Members;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?bool $include_push_preference;
    public ?int $limit;
    public ?\SendbirdSDK\Enums\MemberActiveModeFilterEnum $member_active_mode_filter;
    public ?\SendbirdSDK\Enums\MemberStateFilterEnum $member_state_filter;
    public ?\SendbirdSDK\Enums\MutedMemberFilterEnum $muted_member_filter;
    public ?string $nickname_startswith;
    public ?\SendbirdSDK\Enums\OperatorFilterEnum $operator_filter;
    public ?\SendbirdSDK\Enums\Order\UrlMembersEnum $order;
    public ?bool $show_delivery_receipt;
    public ?bool $show_member_is_muted;
    public ?bool $show_read_receipt;
    public ?string $token;
    public ?string $user_id;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $include_push_preference = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, \SendbirdSDK\Enums\MemberActiveModeFilterEnum|null|\SDKGenerator\Runtime\Omitted $member_active_mode_filter = \SDKGenerator\Runtime\Omitted::Value, \SendbirdSDK\Enums\MemberStateFilterEnum|null|\SDKGenerator\Runtime\Omitted $member_state_filter = \SDKGenerator\Runtime\Omitted::Value, \SendbirdSDK\Enums\MutedMemberFilterEnum|null|\SDKGenerator\Runtime\Omitted $muted_member_filter = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $nickname_startswith = \SDKGenerator\Runtime\Omitted::Value, \SendbirdSDK\Enums\OperatorFilterEnum|null|\SDKGenerator\Runtime\Omitted $operator_filter = \SDKGenerator\Runtime\Omitted::Value, \SendbirdSDK\Enums\Order\UrlMembersEnum|null|\SDKGenerator\Runtime\Omitted $order = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $show_delivery_receipt = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $show_member_is_muted = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $show_read_receipt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $token = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $user_id = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($include_push_preference !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_push_preference = $include_push_preference;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($member_active_mode_filter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->member_active_mode_filter = $member_active_mode_filter;
        }
        if ($member_state_filter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->member_state_filter = $member_state_filter;
        }
        if ($muted_member_filter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->muted_member_filter = $muted_member_filter;
        }
        if ($nickname_startswith !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->nickname_startswith = $nickname_startswith;
        }
        if ($operator_filter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->operator_filter = $operator_filter;
        }
        if ($order !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->order = $order;
        }
        if ($show_delivery_receipt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->show_delivery_receipt = $show_delivery_receipt;
        }
        if ($show_member_is_muted !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->show_member_is_muted = $show_member_is_muted;
        }
        if ($show_read_receipt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->show_read_receipt = $show_read_receipt;
        }
        if ($token !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->token = $token;
        }
        if ($user_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->user_id = $user_id;
        }
        $this->validateLevel('request');
    }
}
