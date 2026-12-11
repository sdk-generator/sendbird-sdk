<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Used by:
 * - SendbirdGroupChannel.Count_preference
 * - getAGroupChannelResponse.Count_preference
 * - inviteAsMembersResponse.Count_preference
 * - updateCountPreferenceOfAChannel_request.Count_preference
 * - updateCountPreferenceOfChannelByUrlResponse.Count_preference
 * - viewCountPreferenceOfAChannelResponse.Count_preference
 */
enum CountPreferenceEnum: string
{
    case All = 'all';
    case False_ = 'false';
    case UnreadMentionedCountOnly = 'unread_mentioned_count_only';
    case UnreadMessageCountOnly = 'unread_message_count_only';
}
