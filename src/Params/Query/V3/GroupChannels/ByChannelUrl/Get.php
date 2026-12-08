<?php

declare(strict_types=1);

namespace SendbirdSDK\Params\Query\V3\GroupChannels\ByChannelUrl;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'member_active_mode' => 'member_active_mode',
            'show_delivery_receipt' => 'show_delivery_receipt',
            'show_member' => 'show_member',
            'show_read_receipt' => 'show_read_receipt',
            'user_id' => 'user_id',
        ],
    ];

    public ?\SendbirdSDK\Enums\V3\GroupChannels\ByChannelUrl\Get\Query\ActiveModeEnum $member_active_mode;
    public ?bool $show_delivery_receipt;
    public ?bool $show_member;
    public ?bool $show_read_receipt;
    public ?string $user_id;

    public function __construct(\SendbirdSDK\Enums\V3\GroupChannels\ByChannelUrl\Get\Query\ActiveModeEnum|null|\SDKGenerator\Runtime\Omitted $member_active_mode = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $show_delivery_receipt = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $show_member = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $show_read_receipt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $user_id = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($member_active_mode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->member_active_mode = $member_active_mode;
        }
        if ($show_delivery_receipt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->show_delivery_receipt = $show_delivery_receipt;
        }
        if ($show_member !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->show_member = $show_member;
        }
        if ($show_read_receipt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->show_read_receipt = $show_read_receipt;
        }
        if ($user_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->user_id = $user_id;
        }
        $this->validateLevel('request');
    }
}
