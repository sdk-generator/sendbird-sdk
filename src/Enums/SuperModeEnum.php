<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Specifies which type of group channels to retrieve. Acceptable values are the following: - all (default): All types of group channels including Supergroup channels are returned. - super: Only Supergroup channels are returned. - nonsuper: Group channels excluding Supergroup channels are returned.
 *
 * Used by:
 * - V3.GroupChannels.Get.Query.Super_mode
 * - V3.Users.ByUserId.Get.Query.Super_mode
 * - V3.Users.ByUserId.MyGroupChannels.Get.Query.Super_mode
 * - V3.Users.ByUserId.UnreadChannelCount.Get.Query.Super_mode
 */
enum SuperModeEnum: string
{
    case All = 'all';
    case Nonsuper = 'nonsuper';
    case Super = 'super';
}
