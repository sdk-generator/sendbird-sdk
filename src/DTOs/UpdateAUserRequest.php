<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;

final class UpdateAUserRequest extends DTO
{
    public ?Strings $discovery_keys;

    public bool $is_active;

    public bool $issue_access_token;

    public int $last_seen_at;

    public bool $leave_all_when_deactivated;

    public ?string $nickname;

    public ?Strings $preferred_languages;

    public string|UploadedFileInterface $profile_file;

    public ?string $profile_url;
}
