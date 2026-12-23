<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;

final class InviteAsMembersRequest extends DTO
{
    public stdClass $hidden_status;

    public stdClass $invitation_status;

    public string $inviter_id;

    #[Required]
    public Strings $user_ids;
}
