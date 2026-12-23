<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum PushTriggerOption: string
{
    case All = 'all';
    case DefaultModel = 'default';
    case FalseModel = 'false';
    case MentionOnly = 'mention_only';
}
