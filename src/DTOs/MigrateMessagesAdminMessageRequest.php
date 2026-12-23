<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\{MigrateMessagesAdminMessageRequestSortedMetaarray, Strings};

final class MigrateMessagesAdminMessageRequest extends DTO
{
    #[Length(max: 128)]
    public string $custom_type;

    public string $data;

    public string $dedup_id;

    public bool $is_silent;

    public Strings $mentioned_user_ids;

    #[Required]
    public string $message;

    #[Wire('message_type')]
    public const string MESSAGE_TYPE = 'ADMM';

    public MigrateMessagesAdminMessageRequestSortedMetaarray $sorted_metaarray;

    #[Required]
    public int $timestamp;
}
