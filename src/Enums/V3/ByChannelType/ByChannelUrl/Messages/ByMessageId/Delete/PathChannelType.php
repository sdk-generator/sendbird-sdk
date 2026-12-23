<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\Delete;

enum PathChannelType: string
{
    case GroupChannels = 'group_channels';
    case OpenChannels = 'open_channels';
}
