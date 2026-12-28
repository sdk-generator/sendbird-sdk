<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ListBotsResponseBotsInnerBotStyle extends DTO
{
    public bool $auto_open;

    public ListBotsResponseBotsInnerBotStyleColor $color;

    public ?string $toggle_button_type;

    public ?string $toggle_button_url;
}
