<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * Specifies the reason for leaving a channel. Acceptable values are admin_removed, admin_deleted, admin_deactivated, left_by_own_choice, and channel_operator_removed.
 *
 * Used by:
 * - leaveAChannel_request.Reason
 */
enum ReasonEnum: string
{
    case ADMINDEACTIVATED = 'ADMIN_DEACTIVATED';
    case ADMINDELETED = 'ADMIN_DELETED';
    case ADMINREMOVED = 'ADMIN_REMOVED';
    case CHANNELOPERATORREMOVED = 'CHANNEL_OPERATOR_REMOVED';
    case LEFTBYOWNCHOICE = 'LEFT_BY_OWN_CHOICE';
}
