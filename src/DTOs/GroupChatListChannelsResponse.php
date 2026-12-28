<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\SendbirdGroupChannelArray;

final class GroupChatListChannelsResponse extends DTO
{
    public SendbirdGroupChannelArray $channels;

    public string $next;

    public int $ts;
}
