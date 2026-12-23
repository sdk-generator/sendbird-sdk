<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Enums\MemberState;

final class CheckIfMemberResponse extends DTO
{
    public bool $is_member;

    public MemberState $state;
}
