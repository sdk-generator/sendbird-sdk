<?php

declare(strict_types=1);

namespace SendbirdSDK\PathParams\V3\Users\ByUserId\Push\ByTokenType;

final class ByToken extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'token',
        'token_type',
        'user_id',
    ];

    public string $token;
    public \SendbirdSDK\Enums\TokenTypeEnum $token_type;
    public string $user_id;

    public function __construct(string $token, \SendbirdSDK\Enums\TokenTypeEnum $token_type, string $user_id)
    {
        $this->token = $token;
        $this->token_type = $token_type;
        $this->user_id = $user_id;
        $this->validateLevel('request');
    }
}
