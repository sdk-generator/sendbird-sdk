<?php

declare(strict_types=1);

namespace SendbirdSDK\PathParams\V3\Users\ByUserId\Push;

final class ByTokenType extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'token_type',
        'user_id',
    ];

    public \SendbirdSDK\Enums\TokenTypeEnum $token_type;
    public string $user_id;

    public function __construct(\SendbirdSDK\Enums\TokenTypeEnum $token_type, string $user_id)
    {
        $this->token_type = $token_type;
        $this->user_id = $user_id;
        $this->validateLevel('request');
    }
}
