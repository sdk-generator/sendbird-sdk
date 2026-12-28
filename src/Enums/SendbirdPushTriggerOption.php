<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum SendbirdPushTriggerOption: string
{
    case All = 'all';
    case MentionOnly = 'mention_only';
    case Off = 'off';
}
