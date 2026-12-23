<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\ListMyGroupChannelsResponseChannels;

final class ListMyGroupChannelsResponse extends DTO
{
    public ListMyGroupChannelsResponseChannels $channels;

    public string $next;

    public int $ts;
}
