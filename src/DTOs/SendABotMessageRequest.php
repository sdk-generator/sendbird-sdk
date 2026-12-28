<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\{SendbirdSortedMetaarray, Strings};
use \SendbirdSDK\Enums\{SendABotMessageRequestMentionType, SendABotMessageRequestMessageType};

final class SendABotMessageRequest extends DTO
{
    public string $apns_bundle_id;

    public stdClass $apple_critical_alert_options;

    #[Required]
    public string $channel_url;

    public int $created_at;

    public string $custom_type;

    public string $data;

    public string $dedup_id;

    public SendbirdExtendedMessagePayload $extended_message_payload;

    public string|UploadedFileInterface $file;

    public bool $is_silent;

    public bool $mark_as_read;

    public SendABotMessageRequestMentionType $mention_type;

    public Strings $mentioned;

    public Strings $mentioned_user_ids;

    public string $message;

    #[Required]
    public SendABotMessageRequestMessageType $message_type;

    public bool $require_auth;

    public bool $send_push;

    public SendbirdSortedMetaarray $sorted_metaarray;

    public string $sound;

    public float $volume;
}
