<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum UpdatePushPreferencesForAChannelRequestPushTriggerOption: string
{
    case All = 'all';
    case DefaultModel = 'default';
    case FalseModel = 'false';
    case MentionOnly = 'mention_only';
}
