<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Used by:
 * - V3.ByChannelType.ByChannelUrl.Messages.Get.Path.Channel_type
 * - V3.ByChannelType.ByChannelUrl.Messages.TotalCount.Get.Path.Channel_type
 * - V3.ByChannelType.ByChannelUrl.Messages.ByMessageId.Delete.Path.Channel_type
 * - V3.ByChannelType.ByChannelUrl.Messages.ByMessageId.SortedMetaarray.Delete.Path.Channel_type
 * - V3.ByChannelType.ByChannelUrl.Metadata.Delete.Path.Channel_type
 */
enum ChannelTypeEnum: string
{
    case GroupChannels = 'group_channels';
    case OpenChannels = 'open_channels';
}
