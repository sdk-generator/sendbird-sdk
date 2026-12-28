<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;
use \SendbirdSDK\Enums\{SendbirdBasicUserInfoRole, SendbirdMemberState, SendbirdPushTriggerOption};

final class SendbirdMember extends DTO
{
    public int $delivered_ts;

    public bool $do_not_disturb;

    public ?Strings $friend_discovery_key;

    public ?string $friend_name;

    public bool $is_active;

    public bool $is_blocked_by_me;

    public bool $is_blocking_me;

    public bool $is_muted;

    public bool $is_online;

    public int $last_seen_at;

    public ?stdClass $metadata;

    public string $muted_description;

    public int $muted_end_at;

    public ?string $nickname;

    public string $profile_url;

    public bool $push_enabled;

    public SendbirdPushTriggerOption $push_trigger_option;

    public int $read_ts;

    public bool $require_auth_for_profile_image;

    public ?SendbirdBasicUserInfoRole $role;

    public ?SendbirdMemberState $state;

    #[Required]
    public string $user_id;
}
