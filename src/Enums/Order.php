<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum Order: string
{
    case ChannelNameAlphabetical = 'channel_name_alphabetical';
    case Chronological = 'chronological';
    case LatestLastMessage = 'latest_last_message';
    case MetadataValueAlphabetical = 'metadata_value_alphabetical';
}
