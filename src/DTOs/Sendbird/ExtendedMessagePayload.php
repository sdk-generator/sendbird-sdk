<?php

declare(strict_types=1);

namespace SendbirdSDK\DTOs\Sendbird;

/**
 * Specifies the extended message payload which is used to send a message with a custom message type.
 */
final class ExtendedMessagePayload extends \SDKGenerator\Runtime\DTO
{
    /**
     * JSON format you want to embed in message, eq : {"title": "title", "image": "https://link.to/image.jpg"}
     */
    public \stdClass $custom_view;
    /**
     * Specifies an array of suggested replies to be sent with the message.
     */
    public \TypedArray\StringArray $suggested_replies;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'suggested_replies' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->suggested_replies = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
