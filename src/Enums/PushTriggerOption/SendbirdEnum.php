<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums\PushTriggerOption;

/**
 * Used by:
 * - SendbirdPushTriggerOption
 */
enum SendbirdEnum: string
{
    case All = 'all';
    case MentionOnly = 'mention_only';
    case Off = 'off';
}
