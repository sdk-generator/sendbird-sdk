<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\{SendAdminMessageRequestBodySortedMetaarray, Strings};
use \SendbirdSDK\Enums\SendAdminMessageRequestBodyMentionType;

final class SendAdminMessageRequestBody extends DTO
{
    public string $apns_bundle_id;

    public string $custom_type;

    public string $data;

    public string $dedup_id;

    public bool $is_silent;

    public SendAdminMessageRequestBodyMentionType $mention_type;

    public Strings $mentioned_user_ids;

    #[Required]
    public string $message;

    #[Wire('message_type')]
    public const string MESSAGE_TYPE = 'ADMM';

    public string|SendAMessageRequestPushMessageTemplateOneOf $push_message_template;

    public bool $send_push;

    public SendAdminMessageRequestBodySortedMetaarray $sorted_metaarray;
}
