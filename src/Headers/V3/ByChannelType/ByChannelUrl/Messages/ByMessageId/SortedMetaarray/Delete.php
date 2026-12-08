<?php

declare(strict_types=1);

namespace SendbirdSDK\Headers\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray;

final class Delete extends \SDKGenerator\Runtime\Headers
{
    public const array OPERATION_FIELDS = [
        'header' => [
            'api-token' => 'apiToken',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'api-token' => 'apiToken',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'apiToken' => 'api-token',
    ];

    public ?string $apiToken;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $apiToken = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($apiToken !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->apiToken = $apiToken;
        }
        $this->validateLevel('request');
    }
}
