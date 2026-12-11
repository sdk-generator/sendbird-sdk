<?php

declare(strict_types=1);

namespace SendbirdSDK\Params\Query\V3\Users\ByUserId;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $custom_types;
    public ?bool $include_unread_count;
    public ?\SendbirdSDK\Enums\SuperModeEnum $super_mode;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $custom_types = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $include_unread_count = \SDKGenerator\Runtime\Omitted::Value, \SendbirdSDK\Enums\SuperModeEnum|null|\SDKGenerator\Runtime\Omitted $super_mode = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($custom_types !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->custom_types = $custom_types;
        }
        if ($include_unread_count !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_unread_count = $include_unread_count;
        }
        if ($super_mode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->super_mode = $super_mode;
        }
        $this->validateLevel('request');
    }
}
