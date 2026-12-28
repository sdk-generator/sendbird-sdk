<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\ListBotsResponseBotsInnerArray;

final class ListBotsResponse extends DTO
{
    public ListBotsResponseBotsInnerArray $bots;

    public string $next;
}
