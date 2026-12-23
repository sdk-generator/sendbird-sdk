<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\{IntegerMap, SendbirdGroupChannelDetailMembers, SendbirdGroupChannelDetailOperators};

final class SendbirdGroupChannelDetail extends DTO
{
    public SendbirdGroupChannelDetailChannel $channel;

    #[Required]
    public string $channel_url;

    public string $cover_url;

    public int $created_at;

    public SendbirdBasicUserInfo $created_by;

    public string $custom_type;

    public string $data;

    public IntegerMap $delivery_receipt;

    public SendbirdDisappearingMessage $disappearing_message;

    public bool $freeze;

    public bool $has_ai_bot;

    public bool $has_bot;

    public int $id;

    public bool $ignore_profanity_filter;

    public bool $is_access_code_required;

    public bool $is_broadcast;

    public bool $is_discoverable;

    public bool $is_distinct;

    public bool $is_ephemeral;

    public bool $is_public;

    public bool $is_super;

    public int $joined_member_count;

    public SendbirdMessageResponse $last_message;

    public int $max_length_message;

    public int $member_count;

    public SendbirdGroupChannelDetailMembers $members;

    public int $message_survival_seconds;

    public string $name;

    public SendbirdGroupChannelDetailOperators $operators;

    public IntegerMap $read_receipt;

    public SendbirdSmsFallback $sms_fallback;

    public int $unread_mention_count;

    public int $unread_message_count;
}
