<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateBotByIdResponse extends DTO
{
    public ViewBotByIdResponseBot $bot;

    public string $bot_callback_url;

    public int $channel_invitation_preference;

    public bool $enable_mark_as_read;

    public bool $is_privacy_mode;

    public bool $show_member;
}
