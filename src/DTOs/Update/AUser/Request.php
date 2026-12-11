<?php

declare(strict_types=1);

namespace SendbirdSDK\DTOs\Update\AUser;

final class Request extends \SDKGenerator\Runtime\DTO
{
    public ?\TypedArray\StringArray $discovery_keys;
    public bool $is_active;
    public bool $issue_access_token;
    /**
     * Format: int64
     */
    public int $last_seen_at;
    public bool $leave_all_when_deactivated;
    public ?string $nickname;
    public ?\TypedArray\StringArray $preferred_languages;
    /**
     * Format: binary
     */
    public string|\Psr\Http\Message\UploadedFileInterface $profile_file;
    public ?string $profile_url;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discovery_keys' => $value === null ? $this->discovery_keys = null : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->discovery_keys = $list : parent::assignMember($name, $value)),
            'is_active' => is_bool($value) ? $this->is_active = $value : parent::assignMember($name, $value),
            'issue_access_token' => is_bool($value) ? $this->issue_access_token = $value : parent::assignMember($name, $value),
            'last_seen_at' => is_int($value) ? $this->last_seen_at = $value : parent::assignMember($name, $value),
            'leave_all_when_deactivated' => is_bool($value) ? $this->leave_all_when_deactivated = $value : parent::assignMember($name, $value),
            'nickname' => $value === null || is_string($value) ? $this->nickname = $value : parent::assignMember($name, $value),
            'preferred_languages' => $value === null ? $this->preferred_languages = null : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->preferred_languages = $list : parent::assignMember($name, $value)),
            'profile_url' => $value === null || is_string($value) ? $this->profile_url = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
