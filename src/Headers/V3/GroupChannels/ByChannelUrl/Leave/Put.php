<?php

declare(strict_types=1);

namespace SendbirdSDK\Headers\V3\GroupChannels\ByChannelUrl\Leave;

final class Put extends \SDKGenerator\Runtime\Headers
{
    public const array OPERATION_FIELDS = [
        'header' => [
            'Api-Token' => 'ApiToken',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'Api-Token' => 'ApiToken',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'ApiToken' => 'Api-Token',
    ];

    public ?string $ApiToken;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $ApiToken = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($ApiToken !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ApiToken = $ApiToken;
        }
        $this->validateLevel('request');
    }
}
