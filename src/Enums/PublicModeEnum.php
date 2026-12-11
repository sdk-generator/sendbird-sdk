<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Restricts the search scope to only retrieve either public or private group channels. Acceptable values are the following: - all (default): All group channels are returned. - private: All private group channels are returned. - public: All public group channels are returned.
 *
 * Used by:
 * - V3.GroupChannels.Get.Query.Public_mode
 * - V3.Users.ByUserId.MyGroupChannels.Get.Query.Public_mode
 */
enum PublicModeEnum: string
{
    case All = 'all';
    case Private_ = 'private';
    case Public_ = 'public';
}
