<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\GroupChatListChannelsResponseChannels;

final class GroupChatListChannelsResponse extends DTO
{
    public GroupChatListChannelsResponseChannels $channels;

    public string $next;

    public int $ts;
}
