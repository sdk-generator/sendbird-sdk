<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums\V3\ByChannelType\ByChannelUrl\Metadata\Delete;

enum PathChannelType: string
{
    case GroupChannels = 'group_channels';
    case OpenChannels = 'open_channels';
}
