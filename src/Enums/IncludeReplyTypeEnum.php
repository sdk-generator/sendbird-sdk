<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Used by:
 * - V3.ByChannelType.ByChannelUrl.Messages.Get.Query.Include_reply_type
 */
enum IncludeReplyTypeEnum: string
{
    case ALL = 'ALL';
    case NONE = 'NONE';
    case ONLYREPLYTOCHANNEL = 'ONLY_REPLY_TO_CHANNEL';
}
