<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum ChannelType: string
{
    case GroupChannels = 'group_channels';
    case OpenChannels = 'open_channels';
}
