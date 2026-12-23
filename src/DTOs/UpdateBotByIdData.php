<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateBotByIdData extends DTO
{
    #[Required]
    public string $bot_callback_url;

    #[Required]
    public string $bot_nickname;

    #[Required]
    public string $bot_profile_url;

    #[Required]
    public string $bot_userid;

    #[Required]
    public int $channel_invitation_preference;

    #[Required]
    public bool $enable_mark_as_read;

    #[Required]
    public bool $is_privacy_mode;

    #[Required]
    public bool $show_member;
}
