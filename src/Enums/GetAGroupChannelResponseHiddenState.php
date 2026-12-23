<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum GetAGroupChannelResponseHiddenState: string
{
    case HiddenAllowAutoUnhide = 'hidden_allow_auto_unhide';
    case HiddenPreventAutoUnhide = 'hidden_prevent_auto_unhide';
    case Unhidden = 'unhidden';
}
