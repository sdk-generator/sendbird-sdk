<?php

declare(strict_types=1);

namespace SendbirdSDK\Params\Query\V3\ByChannelType\ByChannelUrl\Metadata;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'key' => 'key',
            'keys' => 'keys',
        ],
    ];

    public ?string $key;
    public ?string $keys;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $key = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $keys = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($key !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->key = $key;
        }
        if ($keys !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->keys = $keys;
        }
        $this->validateLevel('request');
    }
}
