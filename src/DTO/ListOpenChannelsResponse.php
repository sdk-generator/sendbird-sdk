<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\ListOpenChannelsResponseChannels;

final class ListOpenChannelsResponse extends DTO
{
    public ListOpenChannelsResponseChannels $channels;

    public string $next;

    public int $ts;
}
