<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;
use \SendbirdSDK\Enums\LeaveAChannelRequestReason;

final class LeaveAChannelRequest extends DTO
{
    public LeaveAChannelRequestReason $reason;

    public bool $should_leave_all;

    public bool $should_remove_operator_status;

    #[Required]
    public Strings $user_ids;
}
