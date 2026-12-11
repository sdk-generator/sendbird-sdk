<?php

declare(strict_types=1);

namespace SendbirdSDK\PathParams\V3\Users\ByUserId\Metadata;

final class ByKey extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'key',
        'user_id',
    ];

    public string $key;
    public string $user_id;

    public function __construct(string $key, string $user_id)
    {
        $this->key = $key;
        $this->user_id = $user_id;
        $this->validateLevel('request');
    }
}
