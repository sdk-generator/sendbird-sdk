<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums\PushTriggerOption;

/**
 * The type of notifications trigger applies to group channels when a user is disconnected from Sendbird server. Acceptable values are the following: - default (default): Indicates that a user's notifications trigger setting applies to the specified channel. - all: Indicates that a user receives notifications for all new messages. - mention_only: Indicates that a user only receives notifications for mentioned messages. - off: Indicates that a user doesn't receive any notifications.
 *
 * Used by:
 * - updatePushPreferencesForAChannel_request.Push_trigger_option
 */
enum ChannelRequestEnum: string
{
    case All = 'all';
    case Default_ = 'default';
    case False_ = 'false';
    case MentionOnly = 'mention_only';
}
