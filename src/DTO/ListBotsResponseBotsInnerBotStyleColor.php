<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListBotsResponseBotsInnerBotStyleColor extends DTO
{
    public string $accent_color;

    public string $bot_message_color;

    public string $theme;
}
