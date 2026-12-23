<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\{IntegerMap, InviteAsMembersResponseOperators, SendbirdGroupChannelMembers};
use \SendbirdSDK\Enums\{
    InviteAsMembersResponseCountPreference, InviteAsMembersResponseHiddenState, InviteAsMembersResponseMemberState,
    InviteAsMembersResponseMyRole, SendbirdPushTriggerOption
};

final class InviteAsMembersResponse extends DTO
{
    #[Required]
    public string $channel_url;

    public InviteAsMembersResponseCountPreference $count_preference;

    public string $cover_url;

    public int $created_at;

    public SendbirdBasicUserInfo $created_by;

    public string $custom_type;

    public string $data;

    public stdClass $delivery_receipt;

    public SendbirdDisappearingMessage $disappearing_message;

    public bool $freeze;

    public bool $has_ai_bot;

    public bool $has_bot;

    public InviteAsMembersResponseHiddenState $hidden_state;

    public bool $ignore_profanity_filter;

    public int $invited_at;

    public SendbirdBasicUserInfo $inviter;

    public ?bool $is_access_code_required;

    public bool $is_broadcast;

    public bool $is_discoverable;

    public bool $is_distinct;

    public bool $is_ephemeral;

    public bool $is_exclusive;

    public bool $is_hidden;

    public bool $is_muted;

    public bool $is_public;

    public bool $is_push_enabled;

    public bool $is_super;

    public int $joined_member_count;

    public ?int $joined_ts;

    public SendbirdMessageResponse $last_message;

    public int $max_length_message;

    public int $member_count;

    public InviteAsMembersResponseMemberState $member_state;

    public SendbirdGroupChannelMembers $members;

    public int $message_survival_seconds;

    public ?stdClass $metadata;

    public InviteAsMembersResponseMyRole $my_role;

    public string $name;

    public SendbirdPushTriggerOption $push_trigger_option;

    public IntegerMap $read_receipt;

    public SendbirdSmsFallback $sms_fallback;

    public int $ts_message_offset;

    public int $unread_mention_count;

    public int $unread_message_count;

    public int $user_last_read;

    public InviteAsMembersResponseOperators $operators;
}
