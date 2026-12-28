<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\ListBotsResponseBotsInnerFirstMessagesInnerArray;

final class ListBotsResponseBotsInner extends DTO
{
    public ListBotsResponseBotsInnerBot $bot;

    public string $bot_callback_url;

    public ListBotsResponseBotsInnerBotStyle $bot_style;

    public int $channel_invitation_preference;

    public int $created_at;

    public bool $enable_mark_as_read;

    public ListBotsResponseBotsInnerFirstMessagesInnerArray $first_messages;

    public bool $is_privacy_mode;

    public ListBotsResponseBotsInnerSafeguard $safeguard;

    public bool $show_member;
}
