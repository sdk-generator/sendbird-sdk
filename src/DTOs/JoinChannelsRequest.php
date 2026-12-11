<?php

declare(strict_types=1);

namespace SendbirdSDK\DTOs;

final class JoinChannelsRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'channel_urls',
    ];

    public \TypedArray\StringArray $channel_urls;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'channel_urls' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->channel_urls = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
