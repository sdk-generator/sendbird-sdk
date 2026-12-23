<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateABotResponse extends DTO
{
    #[Required]
    public CreateABotResponseBot $bot;

    public string $bot_callback_url;

    public ListBotsResponseBotsInnerBotStyle $bot_style;

    public int $channel_invitation_preference;

    public int $created_at;

    public bool $enable_mark_as_read;

    public bool $is_privacy_mode;

    public bool $show_member;
}
