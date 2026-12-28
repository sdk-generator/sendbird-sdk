<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\{SendbirdSortedMetaarrayInnerArray, Strings};
use \SendbirdSDK\Enums\{SendABotMessageRequestMentionType, SendAMessageRequestMessageType};

final class SendAMessageRequest extends DTO
{
    public string $apns_bundle_id;

    public stdClass $apple_critical_alert_options;

    public int $created_at;

    public string $custom_type;

    public string $data;

    public string $dedup_id;

    public SendbirdFile $files;

    public bool $include_poll_details;

    public bool $is_silent;

    public bool $mark_as_read;

    public SendABotMessageRequestMentionType $mention_type;

    public Strings $mentioned_user_ids;

    public string $message;

    #[Required]
    public SendAMessageRequestMessageType $message_type;

    public int $poll_id;

    public string|SendAMessageRequestPushMessageTemplateOneOf $push_message_template;

    public bool $require_auth;

    public bool $send_push;

    public SendbirdSortedMetaarrayInnerArray $sorted_metaarray;

    public string $sound;

    public string $thumbnail1;

    public string $thumbnail2;

    public string $thumbnail3;

    public Strings $thumbnails;

    #[Required]
    public string $user_id;

    public float $volume;
}
