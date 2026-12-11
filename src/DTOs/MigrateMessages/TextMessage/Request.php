<?php

declare(strict_types=1);

namespace SendbirdSDK\DTOs\MigrateMessages\TextMessage;

final class Request extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'message',
        'message_type',
        'timestamp',
        'user_id',
    ];

    protected const array VALIDATION = [
        'custom_type' => [
            'maxLength' => 128,
        ],
    ];

    public string $custom_type {
        set {
            $this->assigning('custom_type', $value);
            $this->custom_type = $value;
        }
    }
    public string $data;
    public string $dedup_id;
    public \TypedArray\StringArray $mentioned_user_ids;
    public string $message;
    public \SendbirdSDK\Enums\MessageType\TextMessageRequestEnum $message_type;
    public \SendbirdSDK\Collections\SortedMetaarrayArray $sorted_metaarray;
    /**
     * Format: int64
     */
    public int $timestamp;
    public string $user_id;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom_type' => is_string($value) ? $this->custom_type = $value : parent::assignMember($name, $value),
            'data' => is_string($value) ? $this->data = $value : parent::assignMember($name, $value),
            'dedup_id' => is_string($value) ? $this->dedup_id = $value : parent::assignMember($name, $value),
            'mentioned_user_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->mentioned_user_ids = $list : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            'message_type' => is_string($value) ? $this->message_type = \SendbirdSDK\Enums\MessageType\TextMessageRequestEnum::from($value) : parent::assignMember($name, $value),
            'timestamp' => is_int($value) ? $this->timestamp = $value : parent::assignMember($name, $value),
            'user_id' => is_string($value) ? $this->user_id = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
