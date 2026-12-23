<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ResetChatHistoryResponse extends DTO
{
    public int $ts_message_offset;
}
