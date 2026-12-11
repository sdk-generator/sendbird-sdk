<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums\Order;

/**
 * Used by:
 * - V3.GroupChannels.Get.Query.Order
 * - V3.Users.ByUserId.MyGroupChannels.Get.Query.Order
 */
enum GroupChannelsEnum: string
{
    case ChannelNameAlphabetical = 'channel_name_alphabetical';
    case Chronological = 'chronological';
    case LatestLastMessage = 'latest_last_message';
    case MetadataValueAlphabetical = 'metadata_value_alphabetical';
}
