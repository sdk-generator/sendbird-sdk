<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\{SendTextMessageRequestBodySortedMetaarray, Strings};
use \SendbirdSDK\Enums\SendTextMessageRequestBodyMentionType;

final class SendTextMessageRequestBody extends DTO
{
    public string $apns_bundle_id;

    public stdClass $apple_critical_alert_options;

    public int $created_at;

    public string $custom_type;

    public string $data;

    public string $dedup_id;

    public bool $include_poll_details;

    public bool $is_silent;

    public bool $mark_as_read;

    public SendTextMessageRequestBodyMentionType $mention_type;

    public Strings $mentioned_user_ids;

    #[Required]
    public string $message;

    #[Wire('message_type')]
    public const string MESSAGE_TYPE = 'MESG';

    public int $poll_id;

    public string|SendAMessageRequestPushMessageTemplateOneOf $push_message_template;

    public bool $send_push;

    public SendTextMessageRequestBodySortedMetaarray $sorted_metaarray;

    public string $sound;

    public float $volume;
}
