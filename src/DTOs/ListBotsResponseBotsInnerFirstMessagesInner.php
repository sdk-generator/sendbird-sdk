<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ListBotsResponseBotsInnerFirstMessagesInner extends DTO
{
    public ListBotsResponseBotsInnerFirstMessagesInnerData $data;

    public string $message;
}
