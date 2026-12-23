<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Enums\State2;

final class CheckIfMemberResponse extends DTO
{
    public bool $is_member;

    public State2 $state;
}
