<?php

declare(strict_types=1);

namespace SendbirdSDK\DTOs\Update\AMessage;

final class Request extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'message_type',
    ];

    public string $custom_type;
    public string $data;
    public string $mention_type;
    public \TypedArray\StringArray $mentioned_user_ids;
    public string $message;
    public \SendbirdSDK\Enums\MessageType\AMessageRequestEnum $message_type;
    public string $url;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom_type' => is_string($value) ? $this->custom_type = $value : parent::assignMember($name, $value),
            'data' => is_string($value) ? $this->data = $value : parent::assignMember($name, $value),
            'mention_type' => is_string($value) ? $this->mention_type = $value : parent::assignMember($name, $value),
            'mentioned_user_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->mentioned_user_ids = $list : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            'message_type' => is_string($value) ? $this->message_type = \SendbirdSDK\Enums\MessageType\AMessageRequestEnum::from($value) : parent::assignMember($name, $value),
            'url' => is_string($value) ? $this->url = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
