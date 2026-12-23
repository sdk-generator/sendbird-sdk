<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SendbirdDisappearingMessage extends DTO
{
    public bool $is_triggered_by_message_read;

    public int $message_survival_seconds;
}
