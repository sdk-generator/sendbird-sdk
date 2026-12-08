<?php

declare(strict_types=1);

namespace SendbirdSDK\Headers\V3\Users\ByUserId\MyGroupChannels;

final class Get extends \SDKGenerator\Runtime\Headers
{
    public const array REQUIRED_FIELDS = [
        'apiToken',
    ];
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

    public string $apiToken;

    public function __construct(string $apiToken)
    {
        $this->apiToken = $apiToken;
        $this->validateLevel('request');
    }
}
