<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Used by:
 * - V3.GroupChannels.ByChannelUrl.Members.Get.Query.Operator_filter
 * - V3.ByChannelType.ByChannelUrl.Messages.Get.Query.Operator_filter
 */
enum OperatorFilterEnum: string
{
    case All = 'all';
    case Nonoperator = 'nonoperator';
    case Operator = 'operator';
}
