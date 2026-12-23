<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum UpdateCountPreferenceOfChannelByUrlResponseCountPreference: string
{
    case All = 'all';
    case FalseModel = 'false';
    case UnreadMentionedCountOnly = 'unread_mentioned_count_only';
    case UnreadMessageCountOnly = 'unread_message_count_only';
}
