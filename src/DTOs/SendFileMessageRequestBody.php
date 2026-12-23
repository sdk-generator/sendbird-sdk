<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\{SendFileMessageRequestBodySortedMetaarray, Strings};
use \SendbirdSDK\Enums\SendFileMessageRequestBodyMentionType;

final class SendFileMessageRequestBody extends DTO
{
    public string $apns_bundle_id;

    public stdClass $apple_critical_alert_options;

    public int $created_at;

    public string $custom_type;

    public string $data;

    public string $dedup_id;

    #[Required]
    public SendbirdFile $files;

    public bool $is_silent;

    public bool $mark_as_read;

    public SendFileMessageRequestBodyMentionType $mention_type;

    public Strings $mentioned_user_ids;

    #[Wire('message_type')]
    public const string MESSAGE_TYPE = 'FILE';

    public bool $require_auth;

    public bool $send_push;

    public SendFileMessageRequestBodySortedMetaarray $sorted_metaarray;

    public string $sound;

    public string $thumbnail1;

    public string $thumbnail2;

    public string $thumbnail3;

    public Strings $thumbnails;

    public float $volume;
}
