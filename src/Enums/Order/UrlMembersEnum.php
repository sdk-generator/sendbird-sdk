<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums\Order;

/**
 * Used by:
 * - V3.GroupChannels.ByChannelUrl.Members.Get.Query.Order
 */
enum UrlMembersEnum: string
{
    case MemberNicknameAlphabetical = 'member_nickname_alphabetical';
    case OperatorThenMemberAlphabetical = 'operator_then_member_alphabetical';
}
