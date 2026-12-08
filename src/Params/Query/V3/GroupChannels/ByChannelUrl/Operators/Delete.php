<?php

declare(strict_types=1);

namespace SendbirdSDK\Params\Query\V3\GroupChannels\ByChannelUrl\Operators;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'operator_ids',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'delete_all' => 'delete_all',
            'operator_ids' => 'operator_ids',
        ],
    ];

    public ?bool $delete_all;
    public string $operator_ids;

    public function __construct(string $operator_ids, bool|null|\SDKGenerator\Runtime\Omitted $delete_all = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($delete_all !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->delete_all = $delete_all;
        }
        $this->operator_ids = $operator_ids;
        $this->validateLevel('request');
    }
}
