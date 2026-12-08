<?php

declare(strict_types=1);

namespace SendbirdSDK\Params\Query\V3\Users\ByUserId\UnreadMessageCount;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'custom_types' => 'custom_types',
            'super_mode' => 'super_mode',
        ],
    ];

    public ?string $custom_types;
    public ?string $super_mode;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $custom_types = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $super_mode = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($custom_types !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->custom_types = $custom_types;
        }
        if ($super_mode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->super_mode = $super_mode;
        }
        $this->validateLevel('request');
    }
}
