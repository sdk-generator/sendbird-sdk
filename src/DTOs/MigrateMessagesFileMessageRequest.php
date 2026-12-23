<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\{
    MigrateMessagesFileMessageRequestSortedMetaarray, MigrateMessagesFileMessageRequestThumbnails, Strings
};

final class MigrateMessagesFileMessageRequest extends DTO
{
    public string $custom_field;

    #[Length(max: 128)]
    public string $custom_type;

    public string $dedup_id;

    public string $file_name;

    public int $file_size;

    public string $file_type;

    public Strings $mentioned_user_ids;

    #[Wire('message_type')]
    public const string MESSAGE_TYPE = 'FILE';

    public bool $require_auth;

    public MigrateMessagesFileMessageRequestSortedMetaarray $sorted_metaarray;

    public MigrateMessagesFileMessageRequestThumbnails $thumbnails;

    #[Required]
    public int $timestamp;

    #[Required]
    public string $url;

    #[Required]
    public string $user_id;
}
