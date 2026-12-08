<?php

declare(strict_types=1);

namespace SendbirdSDK\Params\Query\V3\GroupChannels\ByChannelUrl\Operators;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'limit' => 'limit',
            'token' => 'token',
        ],
    ];

    public ?int $limit;
    public ?string $token;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $token = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($token !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->token = $token;
        }
        $this->validateLevel('request');
    }
}
