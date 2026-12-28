<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\SendbirdOpenChannelArray;

final class ListOpenChannelsResponse extends DTO
{
    public SendbirdOpenChannelArray $channels;

    public string $next;

    public int $ts;
}
