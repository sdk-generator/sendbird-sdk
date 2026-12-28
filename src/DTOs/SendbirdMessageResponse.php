<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\{
    SendbirdBasicUserInfoArray, SendbirdFileArray, SendbirdReactionArray, SendbirdSortedMetaarrayInnerArray
};

final class SendbirdMessageResponse extends DTO
{
    public string $channel_type;

    public string $channel_url;

    public int $created_at;

    public string $custom_type;

    public string $data;

    public SendbirdExtendedMessagePayload $extended_message_payload;

    public stdClass $file;

    public SendbirdFileArray $files;

    public bool $is_op_msg;

    public bool $is_removed;

    public bool $is_reply_to_channel;

    public string $mention_type;

    public SendbirdBasicUserInfoArray $mentioned_users;

    public string $message;

    public ?SendbirdMessageResponseMessageEvents $message_events;

    public int $message_id;

    public int $message_retention_hour;

    public int $message_survival_seconds;

    public int $parent_message_id;

    public SendbirdParentMessageInfo $parent_message_info;

    public SendbirdReactionArray $reactions;

    public string $req_id;

    public bool $require_auth;

    public bool $silent;

    public SendbirdSortedMetaarrayInnerArray $sorted_metaarray;

    public stdClass $thread_info;

    public stdClass $translations;

    public string $type;

    public int $updated_at;

    public SendbirdBasicUserInfo $user;
}
