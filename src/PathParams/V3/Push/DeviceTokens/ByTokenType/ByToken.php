<?php

declare(strict_types=1);

namespace SendbirdSDK\PathParams\V3\Push\DeviceTokens\ByTokenType;

final class ByToken extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'token',
        'token_type',
    ];

    public string $token;
    public string $token_type;

    public function __construct(string $token, string $token_type)
    {
        $this->token = $token;
        $this->token_type = $token_type;
        $this->validateLevel('request');
    }
}
