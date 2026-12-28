<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Enums\SendbirdBasicUserInfoRole;

final class SendbirdBasicUserInfo extends DTO
{
    public bool $is_active;

    public bool $is_blocked_by_me;

    public ?stdClass $metadata;

    public ?string $nickname;

    public string $profile_url;

    public bool $require_auth_for_profile_image;

    public SendbirdBasicUserInfoRole $role;

    #[Required]
    public string $user_id;
}
