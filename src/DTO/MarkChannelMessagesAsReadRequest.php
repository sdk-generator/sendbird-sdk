<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MarkChannelMessagesAsReadRequest extends DTO
{
    public string $user_id;
}
