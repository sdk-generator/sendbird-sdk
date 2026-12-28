<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;
use \SendbirdSDK\Enums\SendbirdMemberState;

final class SendbirdUser extends DTO
{
    public string $access_token;

    public int $created_at;

    public ?Strings $discovery_keys;

    public bool $has_ever_logged_in;

    public bool $is_active;

    public bool $is_created;

    public bool $is_hide_me_from_friends;

    public bool $is_online;

    public bool $is_shadow_blocked;

    public int $last_seen_at;

    public string $locale;

    public ?stdClass $metadata;

    public ?string $nickname;

    public string $phone_number;

    public ?Strings $preferred_languages;

    public string $profile_url;

    public bool $require_auth_for_profile_image;

    public ?SendbirdMemberState $state;

    public int $unread_channel_count;

    public int $unread_message_count;

    #[Required]
    public string $user_id;
}
