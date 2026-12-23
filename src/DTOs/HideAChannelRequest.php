<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class HideAChannelRequest extends DTO
{
    public bool $allow_auto_unhide;

    public bool $hide_previous_messages;

    public bool $should_hide_all;

    #[Required]
    public string $user_id;
}
