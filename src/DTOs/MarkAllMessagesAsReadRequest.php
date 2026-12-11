<?php

declare(strict_types=1);

namespace SendbirdSDK\DTOs;

final class MarkAllMessagesAsReadRequest extends \SDKGenerator\Runtime\DTO
{
    /**
     * Specifies an array of one or more group channel URLs where unread messages need to be marked as read. If not specified, unread messages in all group channels a user joined are marked as read.
     */
    public \TypedArray\StringArray $channel_urls;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'channel_urls' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->channel_urls = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
