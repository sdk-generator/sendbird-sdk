<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Restricts the search scope to only retrieve distinct or nondistinct group channels. Acceptable values are the following: - all (default): All group channels are returned. - distinct: Only distinct group channels are returned. - nondistinct: Only group channels that aren't distinct are returned.
 *
 * Used by:
 * - V3.GroupChannels.Get.Query.Distinct_mode
 * - V3.Users.ByUserId.MyGroupChannels.Get.Query.Distinct_mode
 */
enum DistinctModeEnum: string
{
    case All = 'all';
    case Distinct = 'distinct';
    case Nondistinct = 'nondistinct';
}
