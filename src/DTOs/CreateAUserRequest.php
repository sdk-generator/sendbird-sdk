<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;

final class CreateAUserRequest extends DTO
{
    public ?Strings $discovery_keys;

    public bool $issue_access_token;

    public ?stdClass $metadata;

    #[Required, NullableField]
    public ?string $nickname;

    public string|UploadedFileInterface $profile_file;

    #[Required]
    public string $profile_url;

    #[Required]
    public string $user_id;
}
