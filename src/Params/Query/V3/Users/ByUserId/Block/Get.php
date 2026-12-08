<?php

declare(strict_types=1);

namespace SendbirdSDK\Params\Query\V3\Users\ByUserId\Block;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'limit' => 'limit',
            'list' => 'list_',
            'metadatakey' => 'metadatakey',
            'metadatavalues_in' => 'metadatavalues_in',
            'token' => 'token',
            'user_ids' => 'user_ids',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'list' => 'list_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'list_' => 'list',
    ];

    public ?int $limit;
    public ?\SendbirdSDK\Enums\V3\Users\ByUserId\Block\Get\Query\QueryListEnum $list_;
    public ?string $metadatakey;
    public ?string $metadatavalues_in;
    public ?string $token;
    public ?string $user_ids;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, \SendbirdSDK\Enums\V3\Users\ByUserId\Block\Get\Query\QueryListEnum|null|\SDKGenerator\Runtime\Omitted $list_ = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $metadatakey = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $metadatavalues_in = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $token = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $user_ids = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($list_ !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->list_ = $list_;
        }
        if ($metadatakey !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->metadatakey = $metadatakey;
        }
        if ($metadatavalues_in !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->metadatavalues_in = $metadatavalues_in;
        }
        if ($token !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->token = $token;
        }
        if ($user_ids !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->user_ids = $user_ids;
        }
        $this->validateLevel('request');
    }
}
