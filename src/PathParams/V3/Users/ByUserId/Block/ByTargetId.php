<?php

declare(strict_types=1);

namespace SendbirdSDK\PathParams\V3\Users\ByUserId\Block;

final class ByTargetId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'target_id',
        'user_id',
    ];

    public string $target_id;
    public string $user_id;

    public function __construct(string $target_id, string $user_id)
    {
        $this->target_id = $target_id;
        $this->user_id = $user_id;
        $this->validateLevel('request');
    }
}
