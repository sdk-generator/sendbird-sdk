<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\ListBotsResponseBots;

final class ListBotsResponse extends DTO
{
    public ListBotsResponseBots $bots;

    public string $next;
}
